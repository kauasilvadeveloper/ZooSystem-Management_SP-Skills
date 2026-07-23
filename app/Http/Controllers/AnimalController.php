<?php

namespace App\Http\Controllers;

use App\Http\Resources\AnimalResource;
use App\Models\Animal;
use App\Http\Requests\StoreAnimalRequest;
use App\Http\Requests\UpdateAnimalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnimalController extends Controller
{

    public function index()
    {
        $search = request("search");
        $category_id = request("category_id");
        $status_id = request("status_id");
        $risk_id = request("risk_id");

        $excludedAnimalsId = DB::table("excluded_animals")->pluck("animal_id");

        $query = DB::table("animals")
            ->join("feed_classes", "feed_classes.id", "feed_class_id")
            ->join("categories", "categories.id", "category_id")
            ->join("extinction_risks", "extinction_risks.id", "extinction_risk_id")
            ->join("status", "status.id", "status_id")
            ->select(
                "animals.*",
                "feed_classes.name as feed_name",
                "categories.name as category_name",
                "extinction_risks.name as risk_name",
                "status.name as status_name",
            )
            ->whereNotIn("animals.id", $excludedAnimalsId)
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where("animals.name", "like", "%{$search}%")
                        ->orWhere("animals.scientific_name", "like", "%{$search}%");
                });
            })
            ->when($category_id, fn($q, $v) => $q->where("animals.category_id", "=", $category_id))
            ->when($status_id, fn($q, $v) => $q->where("animals.status_id", "=", $status_id))
            ->when($risk_id, fn($q, $v) => $q->where("animals.extinction_risk_id", "=", $risk_id))
            ->orderBy("animals.status_id", "asc")
            ->orderBy("animals.name", "asc");

        $animals = $query->get();

        foreach ($animals as $animal) {
            $pictures = DB::table('animal_pictures')
                ->where('animal_id', "=", $animal->id)->pluck('filepath');
            $animal->pictures = $pictures;
        }

        $categories = DB::table("categories")->get();
        $status = DB::table("status")->get();
        $risks = DB::table("extinction_risks")->get();

        return view("dashboard", compact("animals", "categories", "status", "risks"));
    }


    public function create()
    {
        $categories = DB::table("categories")->get();
        $feeds = DB::table("feed_classes")->get();
        $status = DB::table("status")->get();
        $risks = DB::table("extinction_risks")->get();

        return view("animals.create", compact("feeds", "categories", "status", "risks"));
    }

    public function store(StoreAnimalRequest $request)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data, $request) {
            $animal = Animal::create($data);

            if ($request->hasFile('images')) {
                $slugName = Str::slug($animal->name);
                $pictures = [];

                foreach ($request->file('images') as $index => $image) {
                    $number = $index + 1;
                    $extension = $image->getClientOriginalExtension();
                    $fileName = "{$number}.{$extension}";

                    $relativePath = $image->storeAs("animals/{$slugName}", $fileName, 'public');

                    $pictures[] = [
                        'animal_id'  => $animal->id,
                        'filepath'   => $relativePath, // Salve o path relativo, NÃO a URL absoluta
                    ];
                }

                DB::table("animal_pictures")->insert($pictures);
            }

            return redirect()
                ->route('dashboard')
                ->with('success', 'Animal criado com sucesso!');
        });
    }

    public function incrementVisits(int $id)
    {
        DB::table("animals")->where("id", "=", $id)->increment("visits");

        return response()->json(['success' => true]);
    }

    public function edit($id)
    {
        $status = DB::table('status')->get();
        $animal = Animal::findOrFail($id);
        $pictures = DB::table('animal_pictures')
            ->where('animal_id', "=", $animal->id)->get();

        return view('animals.update', compact('status', 'animal', "pictures"));
    }


    public function update(UpdateAnimalRequest $request, int $id)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data, $request, $id) {
            $animal = Animal::findOrFail($id);

            // 1. Remoção de Imagens Selecionadas
            if (!empty($data['removed_pictures'])) {
                $imagesToDelete = DB::table('animal_pictures')
                    ->whereIn('id', $data['removed_pictures'])
                    ->where('animal_id', $animal->id)
                    ->get(['id', 'filepath']);

                if ($imagesToDelete->isNotEmpty()) {
                    Storage::disk('public')->delete($imagesToDelete->pluck('filepath')->toArray());

                    DB::table('animal_pictures')
                        ->whereIn('id', $imagesToDelete->pluck('id'))
                        ->delete();
                }
            }

            // 2. Adição de Novas Imagens
            if ($request->hasFile('images')) {
                $currentCount = DB::table('animal_pictures')
                    ->where('animal_id', $animal->id)
                    ->count();

                $newFiles = $request->file('images');

                if (($currentCount + count($newFiles)) > 5) {
                    return back()->withErrors(['images' => 'O limite máximo de 5 imagens por animal foi excedido.']);
                }

                $slugName = Str::slug($animal->name);
                $newRecords = [];

                foreach ($newFiles as $image) {
                    // Generates non-colliding unique filenames avoiding race conditions/index recalculations
                    $fileName = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                    $relativePath = $image->storeAs("animals/{$slugName}", $fileName, 'public');

                    $newRecords[] = [
                        'animal_id'  => $animal->id,
                        'filepath'   => $relativePath,
                    ];
                }

                DB::table('animal_pictures')->insert($newRecords);
            }

            // 3. Atualização dos Dados Principais
            $animal->update([
                'description' => $data['description'],
                'size'        => $data['size'],
                'weight'      => $data['weight'],
                'status_id'   => $data['status_id'],
            ]);

            return redirect()->route('dashboard')->with('success', 'Animal atualizado com sucesso.');
        });
    }

    public function destroy(int $id)
    {
        return DB::transaction(function () use ($id) {
            $animal = Animal::findOrFail($id);
            $slugName = Str::slug($animal->name);

            $sourceDir = "animals/{$slugName}";
            $targetDir = "animals/excluded_animals/{$slugName}";

            $pictures = DB::table('animal_pictures')
                ->where('animal_id', $animal->id)
                ->pluck('filepath');

            foreach ($pictures as $filepath) {
                if (Storage::disk('public')->exists($filepath)) {
                    $fileName = basename($filepath);
                    Storage::disk('public')->move($filepath, "{$targetDir}/{$fileName}");
                }
            }

            Storage::disk('public')->deleteDirectory($sourceDir);

            DB::table('animal_pictures')
                ->where('animal_id', $animal->id)
                ->delete();

            $animal->update(['status_id' => 2]);

            DB::table('excluded_animals')->insert([
                'animal_id'  => $animal->id,
            ]);

            return redirect()->route('dashboard')->with('success', 'Animal movido para os arquivos.');
        });
    }

    //API
    public function indexAPI()
    {
        $max_size = request('max_size');
        $min_size = request('min_size');
        $max_weight = request('max_weight');
        $min_weight = request('min_weight');
        $category_id = request('category_id');
        $risk_acronym = request('risk');
        $sort_by = request('sort_by') == "asc" ? "asc" : "desc";

        $query = DB::table('animals')
            ->join('categories', "categories.id", "=", "animals.category_id")
            ->join('status', "status.id", "=", "animals.status_id")
            ->join('extinction_risks', "extinction_risks.id", "=", "animals.extinction_risk_id")
            ->join('feed_classes', "feed_classes.id", "=", "animals.feed_class_id")
            ->select(
                "animals.*",
                "status.name as status_name",
                "categories.name as category_name",
                "extinction_risks.name as risk_name",
                "extinction_risks.acronym as risk_acronym",
                "feed_classes.name as feed_name",
            )
            ->whereNot('animals.status_id', "=", 2)
            ->when($max_size, fn($q, $v) => $q->where("animals.size", "<=", $v))
            ->when($min_size, fn($q, $v) => $q->where("animals.size", ">=", $v))
            ->when($max_weight, fn($q, $v) => $q->where("animals.weight", "<=", $v))
            ->when($min_weight, fn($q, $v) => $q->where("animals.weight", ">=", $v))
            ->when($category_id, fn($q, $v) => $q->where("animals.category_id", "=", $v))
            ->when($risk_acronym, fn($q, $v) => $q->where("extinction_risks.acronym", "=", $v))
            ->orderBy('animals.status_id', 'asc')
            ->orderBy('animals.visits', $sort_by);


        $animals = $query->paginate(10);

        $animalData = AnimalResource::collection($animals->items())->resolve();

        return response()->json([
            "data" => $animalData,
            "pagination" => [
                "current_page" => $animals->currentPage(),
                "total_pages" => $animals->lastPage(),
                "per_page" => $animals->perPage(),
                "next_page_url" => $animals->nextPageUrl(),
                "prev_page_url" => $animals->previousPageUrl(),
            ]
        ]);
    }

    public function showAPI($name)
    {

        $query = DB::table('animals')
            ->join('categories', "categories.id", "=", "animals.category_id")
            ->join('status', "status.id", "=", "animals.status_id")
            ->join('extinction_risks', "extinction_risks.id", "=", "animals.extinction_risk_id")
            ->join('feed_classes', "feed_classes.id", "=", "animals.feed_class_id")
            ->select(
                "animals.*",
                "status.name as status_name",
                "categories.name as category_name",
                "extinction_risks.name as risk_name",
                "extinction_risks.acronym as risk_acronym",
                "feed_classes.name as feed_name",
            )
            ->whereNot('animals.status_id', "=", 2)
            ->where("animals.name", "=", $name);

        $animal = $query->first();

        if (! isset($animal)){
            return response()->json(
                ["data" => "nenhum animal com esse nome"]
            );
        }

        if ($animal->extinction_risk_id == 4) {
            $animal->notice = "Este animal está criticamente ameaçado de extinção";
        }

        $pictures = DB::table('animal_pictures')
            ->where("animal_id", "=", $animal->id)->pluck('filepath')->toArray();

        $animal->pictures = $pictures;

        DB::table("animals")->where("id", "=", $animal->id)->increment("visits");

        $animalData = (new AnimalResource($animal))->resolve();

        return response()->json(
            $animalData
        );
    }
}
