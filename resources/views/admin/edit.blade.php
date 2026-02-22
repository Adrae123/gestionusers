<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
    <style type="text/css">
        .div_deg {
            text-align: center;
            margin: auto;
        }
        .title_deg {
            color: white;
            padding: 40px;
            font-size: 30px;
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: white;
        }
        .form-group input, .form-group textarea {
            width: 50%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .form-group input[type="file"] {
            padding: 5px;
        }
        .form-group img {
            margin-top: 10px;
            max-width: 100px;
            border-radius: 50%;
        }
        .btn-update {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-update:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    @include('admin.header')
    <div class="d-flex align-items-stretch">
        <!-- Sidebar Navigation -->
        @include('admin.sidebar')
        <!-- Sidebar Navigation end -->
        <div class="page-content">
            <div class="page-header">
                <div class="container-fluid">
                    <!-- Affichage des messages de succès ou d'erreur -->
                    @if(session()->has('message'))
                        <div class="alert alert-success">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            {{ session()->get('message') }}
                        </div>
                    @endif

                    <div class="div_deg">
                        <h2 class="title_deg">Update User</h2>

                        <form action="{{ route('update_user', $user->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <!-- Nom -->
                            <div class="form-group">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" value="{{ $user->name }}" required>
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" value="{{ $user->email }}" required>
                            </div>

                            <!-- Téléphone -->
                            <div class="form-group">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" id="phone" value="{{ $user->phone }}">
                            </div>

                            <!-- Adresse -->
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" name="address" id="address" value="{{ $user->address }}">
                            </div>

                            <!-- CNI -->
                            <div class="form-group">
                                <label for="cni">CNI</label>
                                <input type="text" name="cni" id="cni" value="{{ $user->cni }}">
                            </div>

                            <!-- Mot de passe -->
                            <div class="form-group">
                                <label for="password">New Password</label>
                                <input type="password" name="password" id="password">
                            </div>

                            <!-- Confirmation du mot de passe -->
                            <div class="form-group">
                                <label for="password_confirmation">Confirm Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation">
                            </div>

                            <!-- Photo de profil -->
                            <div class="form-group">
                                <label for="photo">Profile Photo</label>
                                <input type="file" name="photo" id="photo">
                                @if ($user->photo)
                                    <img src="{{ Storage::url($user->photo) }}" alt="Profile Photo" class="img-thumbnail">
                                @endif
                            </div>

                            <!-- Bouton de mise à jour -->
                            <div>
                                <input class="btn btn-warning" type="submit" value="Update User">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('admin.footer')
</body>
</html>
