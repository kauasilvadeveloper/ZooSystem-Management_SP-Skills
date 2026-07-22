<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Http\Requests\StoreAnimalRequest;
use App\Http\Requests\UpdateAnimalRequest;
use Illuminate\Support\Facades\DB;

class AnimalController extends Controller
{

    public function index()
    {

        $excludedAnimals = DB::table("excluded_animals")->get("animal_id");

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
            ->orderBy("animals.status_id", "asc")
            ->orderBy("animals.name", "asc");

        $animals = $query->get();

        return view("dashboard", compact("animals"));
    }


    public function create()
    {
        //
    }

    public function store(StoreAnimalRequest $request)
    {
        //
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
