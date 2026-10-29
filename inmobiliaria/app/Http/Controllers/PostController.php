<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Post;
use App\Exports\PostExport;
use App\Imports\PostImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Post\StoreRequest;
use App\Http\Requests\Post\UpdateRequest;
use App\Models\AttributePost;
use App\Models\CategoryPost;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function viewAny(Request $request, User $user)
    {
        $this->authorize('view-any-user', User::class);
        return view('index', [
            $users = User::all()
        ])->with('users', $users);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Post $post, User $user)
    {
        $this->authorize('index', User::class);
        if ($request->ajax()) {
            $auth = Auth::user();
            $posts = Post::withTrashed();
            if($auth->has_role(config('app.administrador_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->join('category_posts', 'posts.categorypost_id', '=', 'category_posts.id')
                ->join('users', 'posts.author_id', '=', 'users.id')
                ->orderBy('posts.created_at', 'DESC')
                ->get();
            }elseif($auth->has_role(config('app.secretario_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->join('category_posts', 'posts.categorypost_id', '=', 'category_posts.id')
                ->join('users', 'posts.author_id', '=', 'users.id')
                ->orderBy('posts.created_at', 'DESC')
                ->get();
            }elseif($auth->has_role(config('app.agente_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->join('category_posts', 'posts.categorypost_id', '=', 'category_posts.id')
                ->join('users', 'posts.author_id', '=', 'users.id')
                ->orderBy('posts.created_at', 'DESC')
                ->get();
            }elseif($auth->has_role(config('app.cliente_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }elseif($auth->has_role(config('app.referente_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }elseif($auth->has_role(config('app.propietario_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->leftJoin('genders', 'users.gender_id', '=', 'genders.id')
                ->leftJoin('countries', 'users.country_id', '=', 'countries.country_code')
                ->leftJoin('states', 'users.state_id', '=', 'states.state_code')
                ->leftJoin('cities', 'users.city_id', '=', 'cities.city_code')
                ->leftJoin('neighborhoods', 'users.neighborhood_id', '=', 'neighborhoods.id')
                ->leftJoin('role_user', 'users.id', '=', 'role_user.user_id')
                ->leftJoin('roles', 'role_user.role_id', '=', 'roles.id')
                ->where('users.id', $auth->id)
                ->get();
            }elseif($auth->has_role(config('app.visitante_role')))
            {
                $posts->select(
                    'posts.id',
                    'posts.title',
                    'posts.subtitle',
                    'posts.slug',
                    'posts.image',
                    'posts.rating',
                    'users.fullname AS author',
                    'posts.active',
                    'posts.created_at',
                    'posts.deleted_at',
                    'category_posts.name AS category'
                )
                ->join('category_posts', 'posts.categorypost_id', '=', 'category_posts.id')
                ->join('users', 'posts.author_id', '=', 'users.id')
                ->orderBy('posts.created_at', 'DESC')
                ->where('users.id', $auth->id)
                ->get();
            }
            return DataTables::of($posts)->addIndexColumn()->addColumn('action', function($post) use ($auth) {
                    $actions = '<div class="divAcciones">';
                    $actions .= '<a href="'.route("backoffice.post.show", $post).'" data-post="'.$post.'" data-id="'.$post->id.'" class="dt-button text-black" title="Ver"><i class="material-icons" style="font-size: 15px;">remove_red_eye</i></a>';
                    $actions .= '<a href="'.route("backoffice.post.edit", $post).'" data-post="'.$post.'" data-id="'.$post->id.'" class="dt-button text-black" title="Editar"><i class="material-icons" style="font-size: 15px;">edit</i></a>';
                    $actions .= '<a '.(($post->deleted_at != NULL) ? 'href="'.route("backoffice.post.restore", $post->slug).'"' : 'javascript:void(0)').' data-post="'.$post.'" data-title="'.$post->title.'" data-id="'.$post->id.'" data-slug="'.$post->slug.'" '.(($post->deleted_at == NULL) ? 'class="dt-button text-black" disabled readonly' : 'class="dt-button text-black botonRestaurar"').'>'.(($post->deleted_at != NULL) ? '<i class="material-icons" style="font-size: 15px;" title="Restaurar">restore</i>' : '<i class="material-icons" style="font-size: 15px;" title="Activo">check</i>').'</a>';
                    $actions .= '<a href="javascript:void(0)" data-title="'.$post->title.'" data-post="'.$post.'" data-id="'.$post->id.'" data-slug="'.$post->slug.'" class="dt-button text-black botonEliminar"  title="Eliminar"><i class="material-icons" style="font-size: 15px;">delete</i></a>';
                    $actions .= '</div>';
                    return $actions;
                })->rawColumns(['action'])
                ->make(true);
        }
        return view('theme.backoffice.pages.post.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(User $user)
    {
        $this->authorize('create', $user);
        $auth = Auth::user()->id;
        return view('theme.backoffice.pages.post.create', [
            'roles' => Auth::user()->visible_roles(),
            'category_posts' => CategoryPost::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'attribute_posts' => AttributePost::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'authors' => User::where('active', '=', 'Si')
            ->where('id', '=', $auth)
            ->limit(1)
            ->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRequest $request, Post $post)
    {
        $post = $post->store($request);
        if($request->hasFile('file'))
        {
            $document = $request->file('file');
            $id = $post->id;
            $nameDocument = $id.'.'.$document->getClientOriginalExtension();
            $routeImageDocument = 'posts/files/'.$id.'/'.'main/';
            $document->move($routeImageDocument, $nameDocument);
            $post->file = $nameDocument;
        }
        if($request->hasFile('files'))
        {
            $count = 0;
            foreach($request->file('files') as $document)
            {
                $count = $count + 1;
                $id = $post->id;
                $nameDocuments = $id.'-'.$count.'.'.$document->getClientOriginalExtension();
                $routeImageDocuments = 'posts/files/'.$id.'/'.'others/';
                $document->move($routeImageDocuments, $nameDocuments);
                $post->documents = $nameDocuments;
            }
        }
        if($request->hasFile('image'))
        {
            $photo = $request->file('image');
            $namePhoto = $post->id.'.jpg';
            $id = $post->id;
            $routeImagePhoto = 'posts/images/'.$id.'/'.'main/';
            $postPhoto = $photo->move($routeImagePhoto, $namePhoto);
            Image::make($postPhoto)->resize(1080, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($postPhoto);
            $post->image = $namePhoto;
        }
        if($request->hasFile('images'))
        {
            $count = 0;
            foreach($request->file('images') as $photo)
            {
                $count = $count + 1;
                $namePhotos = $post->id.'-'.$count.'.'.'jpg';
                $id = $post->id;
                $routeImagePhotos = 'posts/images/'.$id.'/'.'others/';
                $postPhotos = $photo->move($routeImagePhotos, $namePhotos);
                Image::make($postPhotos)->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($postPhotos);
                $post->photos = $namePhotos;
            }
        }
        if($request->hasFile('video'))
        {
            $video = $request->file('video');
            $id = $post->id;
            $nameVideo = $id.'.'.$video->getClientOriginalExtension();
            $routeImageVideo = 'posts/videos/'.$id.'/'.'main/';
            $video->move($routeImageVideo, $nameVideo);
            $post->video = $nameVideo;
        }
        if($request->hasFile('videos'))
        {
            $count = 0;
            foreach($request->file('videos') as $video)
            {
                $count = $count + 1;
                $id = $post->id;
                $nameVideos = $id.'-'.$count.'.'.$video->getClientOriginalExtension();
                $routeImageVideos = 'posts/videos/'.$id.'/'.'others/';
                $video->move($routeImageVideos, $nameVideos);
                $post->videos = $nameVideos;
            }
        }
        if($request->hasFile('audio'))
        {
            $audio = $request->file('audio');
            $id = $post->id;
            $nameAudio = $id.'.'.$audio->getClientOriginalExtension();
            $routeImageAudio = 'posts/audios/'.$id.'/'.'main/';
            $audio->move($routeImageAudio, $nameAudio);
            $post->audio = $nameAudio;
        }
        if($request->hasFile('audios'))
        {
            $count = 0;
            foreach($request->file('audios') as $audio)
            {
                $count = $count + 1;
                $id = $post->id;
                $nameAudios = $id.'-'.$count.'.'.$audio->getClientOriginalExtension();
                $routeImageAudios = 'posts/audios/'.$id.'/'.'others/';
                $audio->move($routeImageAudios, $nameAudios);
                $post->audios = $nameAudios;
            }
        }
        $post->author_id = Auth::user()->id;
        $post->save();
        alert()->success('Éxito','La noticia '.$request->title.' se ha creado!.');
        //event(new PostPublished("consultamisinmuebles@gmail.com"));
        return redirect()->route('backoffice.post.show', $post);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function show(Post $post)
    {
        $this->authorize('view', $post);
        $auth = Auth::user()->id;
        return view('theme.backoffice.pages.post.show', [
            'post' => Post::withTrashed()->find($post->id),
            'category_posts' => CategoryPost::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'attribute_posts' => AttributePost::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'authors' => User::where('active', '=', 'Si')
            ->where('id', '=', $auth)
            ->limit(1)
            ->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {
        $this->authorize('update', $post);
        $auth = Auth::user()->id;
        return view('theme.backoffice.pages.post.edit', [
            'post' => $post,
            'roles' => Auth::user()->visible_roles(),
            'category_posts' => CategoryPost::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'attribute_posts' => AttributePost::where('active', '=', 'Si')
            ->orderBy('name', 'ASC')
            ->get(),
            'authors' => User::where('active', '=', 'Si')
            ->where('id', '=', $auth)
            ->limit(1)
            ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRequest $request, Post $post)
    {
        $post->my_update($request);
        if($request->hasFile('file'))
        {
            $document = $request->file('file');
            $id = $post->id;
            $nameDocument = $id.'.'.$document->getClientOriginalExtension();
            $routeImageDocument = 'posts/files/'.$id.'/'.'main/';
            $document->move($routeImageDocument, $nameDocument);
            $post->file = $nameDocument;
        }
        if($request->hasFile('files'))
        {
            $count = 0;
            foreach($request->file('files') as $document)
            {
                $count = $count + 1;
                $id = $post->id;
                $nameDocuments = $id.'-'.$count.'.'.$document->getClientOriginalExtension();
                $routeImageDocuments = 'posts/files/'.$id.'/'.'others/';
                $document->move($routeImageDocuments, $nameDocuments);
                $post->documents = $nameDocuments;
            }
        }
        if($request->hasFile('image'))
        {
            $photo = $request->file('image');
            $namePhoto = $post->id.'.jpg';
            $id = $post->id;
            $routeImagePhoto = 'posts/images/'.$id.'/'.'main/';
            $postPhoto = $photo->move($routeImagePhoto, $namePhoto);
            Image::make($postPhoto)->resize(1080, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })->save($postPhoto);
            $post->image = $namePhoto;
        }
        if($request->hasFile('images'))
        {
            $count = 0;
            foreach($request->file('images') as $photo)
            {
                $count = $count + 1;
                $namePhotos = $post->id.'-'.$count.'.'.'jpg';
                $id = $post->id;
                $routeImagePhotos = 'posts/images/'.$id.'/'.'others/';
                $postPhotos = $photo->move($routeImagePhotos, $namePhotos);
                Image::make($postPhotos)->resize(1024, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->save($postPhotos);
                $post->photos = $namePhotos;
            }
        }
        if($request->hasFile('video'))
        {
            $video = $request->file('video');
            $id = $post->id;
            $nameVideo = $id.'.'.$video->getClientOriginalExtension();
            $routeImageVideo = 'posts/videos/'.$id.'/'.'main/';
            $video->move($routeImageVideo, $nameVideo);
            $post->video = $nameVideo;
        }
        if($request->hasFile('videos'))
        {
            $count = 0;
            foreach($request->file('videos') as $video)
            {
                $count = $count + 1;
                $id = $post->id;
                $nameVideos = $id.'-'.$count.'.'.$video->getClientOriginalExtension();
                $routeImageVideos = 'posts/videos/'.$id.'/'.'others/';
                $video->move($routeImageVideos, $nameVideos);
                $post->videos = $nameVideos;
            }
        }
        if($request->hasFile('audio'))
        {
            $audio = $request->file('audio');
            $id = $post->id;
            $nameAudio = $id.'.'.$audio->getClientOriginalExtension();
            $routeImageAudio = 'posts/audios/'.$id.'/'.'main/';
            $audio->move($routeImageAudio, $nameAudio);
            $post->audio = $nameAudio;
        }
        if($request->hasFile('audios'))
        {
            $count = 0;
            foreach($request->file('audios') as $audio)
            {
                $count = $count + 1;
                $id = $post->id;
                $nameAudios = $id.'-'.$count.'.'.$audio->getClientOriginalExtension();
                $routeImageAudios = 'posts/audios/'.$id.'/'.'others/';
                $audio->move($routeImageAudios, $nameAudios);
                $post->audios = $nameAudios;
            }
        }
        $post->author_id = Auth::user()->id;
        $post->update();
        alert()->success('Éxito','La noticia '.$request->title.' se ha actualizado!.');
        return redirect()->route('backoffice.post.show', $post);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->active = 'No';
        $post->update();
        $post->delete();
        return response()->json(['success' => true, 'message' => "Noticia Eliminada exitosamente."], 200);
    }

    public function restore(Request $request, Post $post)
    {
        dd($post);
        $this->authorize('restore', $post);
        if($post != null)
        {
            $post = Post::withTrashed()
            ->where('id', $request['id'])
            ->orWhere('slug', $request['slug']);
            if($post != null)
            {
                if($post->trashed())
                {
                    $post->restore();
                    $post->active = 'Si';
                    $post->update();
                    return response()->json(['success' => true, 'message' => "Noticia restaurada exitosamente."], 200);
                }
                else
                {
                    $post->delete();
                    $post->active = 'No';
                    $post->update();
                    return response()->json(['error' => true, 'message' => "Noticia no se restauró."], 500);
                }
            }
        }
        return redirect()->route('backoffice.post.index');
    }

    public function make_restore(Post $post, User $user)
    {
        $this->authorize('make-restore-post', $user);
        $post->restore();
        alert('Éxito','Inmueble restaurado','success');
        return redirect()->route('backoffice.post.index');
    }

    public function forcedelete(Post $post)
    {
        $this->authorize('force-delete', $post);
    }

    public function print(Post $post)
    {
        //
    }

    public function export(Request $request, User $user, Post $post)
    {
        $this->authorize('export', $post);
        return Excel::download(new PostExport, 'Noticias.xlsx');
        return redirect()->route('backoffice.post.index');
        alert('Éxito','Noticias exportadas','success');
    }

    public function import(Request $request, User $user, Post $post)
    {
        $this->authorize('import', $post);
        return view('theme.backoffice.pages.post.import');
    }

    public function make_import(Request $request, User $user)
    {
        $this->authorize('import', $user);
        Excel::import(new PostImport, $request->file('excel'));
        return redirect()->route('backoffice.post.index');
        alert('Éxito','Noticias importadas','success');
    }
}
