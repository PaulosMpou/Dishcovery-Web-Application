<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller{

    public function generate(Request $request){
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
                        'content' => "Generate a recipe using the following ingredients:  $ingredientsText.
                    Return a JSON object with exactly two keys. One called 'title' and one 'recipe'.
                    The 'title' should contain the recipe name. The 'recipe' should contain the instructions in plain text, without markdown formatting. Write the recipe in continuous prose. Include ingredient quantities naturally within the cooking instructions. Do not include separate ingredient lists, bullet points, numbered steps or section headings."
                    ]
                ]
            ]);
        $recipe = json_decode($request->json()['choices'][0]['message']['content'], true);
        return response()->json($recipe);
    }


    public function save(Request $request){

        $request->validate([
            'title' => 'required|string|max:255',
            'recipe_text' => 'required|string'
        ]);

        $title = $request->input('title');
        $recipeText = $request->input('recipe_text');

        $saved = DB::table('recipes')->insert([
            'title' => $title,
            'recipe_text' => $recipeText
        ]);

        if ($saved) {
            return response()->json(['success' => true], 201);
        }

        return response()->json(['success' => true], 500);
    }
}
