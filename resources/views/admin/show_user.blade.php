<!DOCTYPE html>
<html>
  <head>
   @include('admin.css')
   <style type="text/css">
   .div_center
   {
    text-align: center;
    margin: auto;
    font-size: 30px;
    color:white;
   }
   .table_center
   {
     text-align: center;
     margin: auto;
     border: 1px solid yellowgreen;
     margin-top: 50px;
   }
   th{
    background-color: skyblue;
    padding: 10px;
    font-size: 20px;
    font-weight: bold;
    color: black;
   }
   .photo
   {
    width: 80px;
    height: 50%;
   }

   </style>
  </head>
  <body>
  @include('admin.header')
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
    @include('admin.sidebar')
      <!-- Sidebar Navigation end-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">

                @if(session()->has('message'))
                <div class="alert alert-success">

                   <button type="button" class="close"  data-dismiss="alert"  aria-hidden ="true">x</button>
                   {{session()->get('message')}}
                </div>

                @endif

               </div>

     <div>
              <h2 class="div_center">List of Users</h2>
        <table class="table_center">
            <tr >

                <th>Nom</th>
                <th>Email</th>
                <th>phone</th>
                <th>address</th>
                <th>CNI</th>
                <th>photo</th>


            </tr>
            @foreach ( $user as $user )
            <tr>

                <td> {{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td>{{$user->phone}}</td>
                <td>{{$user->address}}</td>
                <td>{{$user->cni}}</td>
                <td>
                    <img class="photo"         src="photo/{{$user->photo}}">
                       </td>

                <td>
              <td>
                <a href="{{url('user_delete',$user->id)}}"    class="btn btn-danger">Delete</a>
                <a href="{{url('edit',$user->id)}}"    class="btn btn-info">Update</a>
              </td>

            </tr>
            @endforeach
        </table>
     </div>



    </div>
 </div>
</div>
       @include('admin.footer')
  </body>
</html>

