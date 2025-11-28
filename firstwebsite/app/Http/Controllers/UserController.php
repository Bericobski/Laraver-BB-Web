<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    /*
    // Mostrar todos los usuarios
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // Formulario para crear usuario
    public function create()
    {
        return view('users.create');
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    // Mostrar usuario específico
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // Formulario para editar usuario
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Actualizar usuario
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|min:4',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado.');
    }

    // Eliminar usuario
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado.');
    }

    // Login simple
    public function loginForm()
    {
        return view('users.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['user_id' => $user->id]);
            return redirect()->route('users.index')->with('success', 'Inicio de sesión correcto.');
        }

        return back()->withErrors(['email' => 'Credenciales inválidas']);
    }

    public function logout()
    {
        session()->forget('user_id');
        return redirect()->route('login.form')->with('success', 'Sesión cerrada.');
    }
        */





    //Queremos mostrar una view para registrar usuarios
    public function showRegister()
    {
        return view('users.register');
    }


    public function showLogin()
    {
        return view('users.login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:250',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4|confirmed',
        ]);

        $user = User::create($validated);

        Auth::login($user);  
        
        return redirect()->route('home');
    
    
    }


    public function login(Request $request)
    {
        $validated = $request->validate([
            
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(  Auth::attempt($validated)){
            $request->session()->regenerate(); //Regenerate the session to avoid session fixation attacks

            return redirect()->route('home');
        }

        throw ValidationException::withMessages([
            'credentials' => 'The provided credentials do not match our records.',
        ]); //If the login fails, throw a validation exception with a custom message

        
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate(); //Remove all data from the session completly
        $request->session()->regenerateToken(); //New token for the new session

        return redirect()->route('home');
    }


    // Mostrar todos los usuarios
    public function index()
    {
        $users = User::all(); // obtiene todos los usuarios
        return view('users.index', compact('users'));
    }

    // Eliminar un usuario
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        // redirigir de nuevo al listado con un mensaje
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }

}
