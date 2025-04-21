<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BackgroundController extends Controller
{
    public function index()
    {
        $backgroundsDir = public_path('images/backgrounds');
        $backgrounds = File::files($backgroundsDir);
        
        $backgroundsList = [];
        foreach($backgrounds as $background) {
            if(in_array(strtolower(pathinfo($background, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $backgroundsList[] = [
                    'name' => basename($background),
                    'path' => 'images/backgrounds/' . basename($background),
                    'size' => round(filesize($background) / 1024, 2), // Size in KB
                    'last_modified' => date('Y-m-d H:i:s', filemtime($background))
                ];
            }
        }
        
        return view('admin.backgrounds', compact('backgroundsList'));
    }
    
    public function upload(Request $request)
    {
        $request->validate([
            'background' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
        
        if ($request->hasFile('background')) {
            $image = $request->file('background');
            $imageName = 'bg-' . time() . '.' . $image->getClientOriginalExtension();
            
            // Move the uploaded image to the backgrounds directory
            $image->move(public_path('images/backgrounds'), $imageName);
            
            return redirect()->route('admin.backgrounds')->with('success', 'Image d\'arrière-plan téléchargée avec succès.');
        }
        
        return back()->with('error', 'Erreur lors du téléchargement de l\'image.');
    }
    
    public function setActive(Request $request)
    {
        $request->validate([
            'background' => 'required|string',
        ]);
        
        $backgroundFile = public_path('images/backgrounds/' . $request->background);
        
        if (File::exists($backgroundFile)) {
            // Create a copy of the selected image as bg-pattern.jpg
            File::copy($backgroundFile, public_path('images/backgrounds/bg-pattern.jpg'));
            
            return redirect()->route('admin.backgrounds')->with('success', 'Image d\'arrière-plan définie comme active.');
        }
        
        return back()->with('error', 'Image d\'arrière-plan non trouvée.');
    }
    
    public function delete(Request $request)
    {
        $request->validate([
            'background' => 'required|string',
        ]);
        
        $backgroundFile = public_path('images/backgrounds/' . $request->background);
        
        // Don't allow deletion of the active background
        if (basename($backgroundFile) === 'bg-pattern.jpg') {
            return back()->with('error', 'Vous ne pouvez pas supprimer l\'image d\'arrière-plan active.');
        }
        
        if (File::exists($backgroundFile)) {
            File::delete($backgroundFile);
            return redirect()->route('admin.backgrounds')->with('success', 'Image d\'arrière-plan supprimée avec succès.');
        }
        
        return back()->with('error', 'Image d\'arrière-plan non trouvée.');
    }
}
