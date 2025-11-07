<?php
namespace App\Http\Controllers;

use App\Models\Genre;
use App\Services\DessinateurService;
use App\Services\GenreService;
use App\Models\Manga;

use App\Services\MangaService;
use App\Services\ScenaristeService;
Use Exception;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MangaController extends Controller
{
    public function listMangas()
    {
        try {
            $service = new MangaService();
            $mangas = $service->getListMangas();
            $serviceG = new GenreService();
            $genre = $serviceG->getListGenres();
            $titre="Liste des Mangas";
            foreach ($mangas as $manga) {
                if (!file_exists('assets\\images\\' . $manga->couverture)) {
                    //$manga->couverture="erreur.png";
                }
            }
            return view('listMangas', compact('mangas', 'genre', 'titre'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function addManga()
    {
        try {
            $manga = new Manga();
            return $this->showManga($manga);
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function editManga($id)
    {
        try {
            $service = new MangaService();
            $manga = $service->getManga($id);
            return $this->showManga($manga);
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    private function showManga(Manga $manga)
    {
        $serviceG = new GenreService();
        $genres = $serviceG->getListGenres();

        $serviceD = new DessinateurService();
        $dessinateurs = $serviceD->getListDessinateur();

        $serviceS = new ScenaristeService();
        $scenaristes = $serviceS->getListScenariste();

        return view('formManga', compact('manga', 'genres', 'dessinateurs', 'scenaristes'));
    }


    function validManga(Request $request)
    {
        try {
            $service = new MangaService();
            $id = $request->get('id');
            if ($id) {
                $manga = $service->getManga($id);
            } else {
                $manga = new Manga();
            }
            $manga->titre = $request->input('titre');
            $manga->id_genre = $request->input('genre');
            $manga->id_dessinateur = $request->input('dessinateur');
            $manga->id_scenariste = $request->input('scenariste');
            $manga->prix = $request->input('prix');

            $couv = $request->file('couv');

            if ($couv) {
                $manga->couverture = $couv->getClientOriginalName();
                $couv->move(public_path() . '\assets\images', $manga->couverture);
            }
            try {
                $request->validate([
                    'titre' => 'required|max:250',
                    'genre' => 'required|exists:genre,id_genre',
                    'dessinateur' => 'required|exists:dessinateur,id_dessinateur',
                    'scenariste' => 'required|exists:scenariste,id_scenariste',
                    'prix' => 'required|numeric|between:0,1000',
                ]);
                if (!$manga->couverture) {
                    throw ValidationException::withMessages(['couv' => 'Vous devez fournir une image de couverture']);
                }
            } catch (ValidationException $exception) {
                return $this->showManga($manga)->withErrors($exception->validator);
            }
            $service->saveManga($manga);
            return redirect(route('listMangas'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function removeManga($id)
    {
        try {
            $service = new MangaService();
            $service->deleteManga($id);
            return redirect(route('listMangas'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function selectGenre()
    {
        try {
            $service = new GenreService();
            $genres = $service->getListGenres();

            return view('formMangaGenre', compact('genres'));
        } catch (ValidationException $exception) {
            return redirect(route('selectGenre'))->withErrors( $exception->validator);
        }

    }



    public function validGenre(Request $request)
    {
        try {
            $id_genre = $request->input('genre');

            if (!$id_genre) {
                $service = new GenreService();
                $genres = $service->getListGenres();
                return view('formMangaGenre', compact('genres'))
                    ->withErrors(['genre' => 'Vous devez sélectionner un genre.']);
            }

            $serviceG = new GenreService();
            $serviceM = new MangaService();

            $mangas = $serviceM->getListParGenres($id_genre);
            $genre = $serviceG->getListGenres();

            $titre = "Lister Mangas par genre: " . ($mangas->first()->lib_genre ?? '');

            return view('listMangas', compact('mangas', 'genre', 'titre'));

        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }


}
