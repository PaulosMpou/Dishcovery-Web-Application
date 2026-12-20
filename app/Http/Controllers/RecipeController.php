<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{

    public function generate(Request $request)
    {
        $ingredients = $request->input('ingredients');
        $ingredientsText = implode(', ', $ingredients);
        $request = Http::withToken(config('services.groq.api_key'))
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => 'openai/gpt-oss-120b',
                'response_format' => [
                    'type' => 'json_object'
                ],
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => "Generate a recipe using the following ingredients: $ingredientsText.
                                      Return a JSON object with exactly four keys: 'title', 'recipe', 'duration' and 'difficulty'.

                                      The 'title' should contain the recipe name.
                                      The 'recipe' should contain the instructions in plain text, without markdown formatting.
                                      Write the recipe in continuous prose. Include ingredient quantities naturally within the cooking instructions.
                                      Do not include separate ingredient lists, bullet points, numbered steps or section headings.

                                      The 'duration' should contain the estimated total preparation and cooking time in minutes, as a positive integer.
                                      The 'difficulty' should contain exactly one of the following values: 'Easy', 'Medium' or 'Hard'.

                                      If any of the data that is passed to you is non-edible, looks like nonsense for testing, e.g. 'dsadasdas', or is something inappropriate, return the following values:
                                      'title': 'Oops, looks like something went wrong!'
                                      'recipe': 'Make sure your input ingredients are edible! If you suspect that something is wrong, contact the creator!'
                                      'duration': null
                                      'difficulty': null.

Foods, ingredients, liquids used for cooking and seasoning ingredients are allowed."
                    ]
                ]
            ]);
        $recipe = json_decode($request->json()['choices'][0]['message']['content'], true);
        return response()->json($recipe);
    }


    public function save(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'recipe_text' => 'required|string',
            'duration' => 'required|integer|min:1|max:65535',
            'difficulty' => 'required|in:Easy,Medium,Hard'
        ]);

        $title = $request->input('title');
        $recipeText = $request->input('recipe_text');
        $duration = $request->input('duration');
        $difficulty = $request->input('difficulty');


        $saved = DB::table('recipes')->insert([
            'title' => $title,
            'recipe_text' => $recipeText,
            'duration' => $duration,
            'difficulty' => $difficulty
        ]);

        if ($saved) {
            return response()->json(['success' => true], 201);
        }

        return response()->json(['success' => true], 500);
    }

    public function fetchRecipes(Request $request)
    {

        try {
            $recipesFetched = DB::table('recipes')->select('*')->get();
            return view('pages/saved-recipes', [
                'recipes' => $recipesFetched
            ]);
        } catch (\Exception $e) {
            report($e);
            abort(500);
        }
    }

    public function delete($id){
        $deleted = DB::table('recipes')->where('id', $id)->delete();
        if($deleted){
            return response()->json(['success' => true], 200);
        }

        return response()->json(['success' => false, 404]);
    }

    public function view($id){
        $recipe = DB::table('recipes')->where('id', $id)->first();

        if(!$recipe){
            abort(404);
        }

        return view('pages.recipe', [
            'recipe' => $recipe
        ]);
    }
}

