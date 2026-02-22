<?php
/*namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
     public function index()
     {
           if(Auth::id())
           {
            $user_type = Auth()->user()->usertype();
            if($user_type == 'admin')
            {
                return view('admin.');
            }
            else if ($user_type == 'user')
            {
                      return view('home.index');
            }
           }
     }
}*/
namespace App\Http\Controllers;

use App\category as AppCategory;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
//use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
class AdminController extends Controller
{
    public function index()
    {
        if (Auth::id())  // Vérifie si l'utilisateur est connecté
        {
            $user_type = Auth::user()->usertype; // Accéder à la propriété

            if ($user_type == 'admin') {
                $user= User::all()->connt();
                return view('admin.index',compact('user')); // Remplace 'admin.' par le bon nom de vue
            } elseif ($user_type == 'user') {
                return view('home.index');
            } else {
                return redirect('/'); // Redirige si le type d'utilisateur est inconnu
            }
        }

        return redirect('/login'); // Redirige vers la connexion si non authentifié
    }

    /*public function category_page()
    {   $data = Category ::all();
        return view('admin.category',compact('data'));
    }

    public function add_category(Request $request)
    {
           $data = new Category;
            $data -> cat_title = $request ->category;
            $data ->save();
            return redirect()->back()->with('message','category added succefuly');
    }

    public function cat_delete($id )
    {
        $data =Category::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function edit_category($id)
    {
        $data =Category::find($id);
        return view('admin.edit_category',compact('data'));
    }

    public function update_category(Request $request,$id)
    {   $data = Category::find($id);
       $data->cat_title = $request->cat_name;
       $data->save();
            return redirect('/category_page')->with('message','category apdated succefuly');
    }*/


  public function dash()
{
    $usersCount = User::count();
    return view('admin.dash', compact('usersCount'));

}

    public function add_user()
    {    $data = User::all();
        return view('admin.add_user',compact('data'));
    }

    public function store_user(Request $request)
    {
        $user = new User;
        $user->name =$request->name;
        $user->email =$request->email;
       // $user->password =$request->password;
        $user->phone =$request->phone;
        $user->address =$request->address;
        $user->cni=$request->cni;
        $photo=$request->photo;

        if($photo)
        {
            $photo=time().'.'.$photo->getClientOriginalExtension();
            $request->photo->move('photo',$photo);
            $user->photo=$photo;
        }

       $user->save();
       return  redirect()->back()->with('message','user added succefuly');
    }



    public function show_user()
    {     $user=User::all();

        return view('admin.show_user',compact('user'));
    }

    public function user_delete($id )
    {
        $data =User::find($id);

        $data->delete();
        return redirect()->back()->with('message','user Deleted succefuly');;
    }

    public function edit($id)
    {
        // Récupérer l'utilisateur par son ID
        $user = User::find($id);

        // Passer l'utilisateur à la vue
        return view('admin.edit', compact('user'));
    }
    public function update(Request $request, $id)
    {
        // Récupérer l'utilisateur à modifier
        $user = User::find($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'cni' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        // Mettre à jour les informations de l'utilisateur
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->cni = $request->cni;

        // Mettre à jour le mot de passe si fourni
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Mettre à jour la photo de profil si fournie
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo && Storage::exists($user->photo)) {
                Storage::delete($user->photo);
            }

            // Enregistrer la nouvelle photo
            $photoPath = $request->file('photo')->store('profile_photos', 'public');
            $user->photo = $photoPath;
        }

        // Sauvegarder les modifications
        $user->save();

        // Rediriger avec un message de succès
        return redirect('/show_user')->with('message', 'User updated succefuly.');
    }
}

