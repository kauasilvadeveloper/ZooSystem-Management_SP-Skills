<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Http\Requests\StoreAnimalRequest;
use App\Http\Requests\UpdateAnimalRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AnimalController extends Controller
{

    public function index()
    {
        $search = request("search");
        $category_id = request("category_id");
        $status_id = request("status_id");
        $risk_id = request("risk_id");

        $excludedAnimalsId = DB::table("excluded_animals")->get("animal_id");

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

    public function show(Animal $animal)
    {
        //
    }

    public function edit(Animal $animal)
    {
        //
    }


    public function update(UpdateAnimalRequest $request, Animal $animal)
    {
        //
    }


    public function destroy(Animal $animal)
    {
        //
    }
}
