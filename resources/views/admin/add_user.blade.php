<!DOCTYPE html>
<html>

  <head>
    <style type="text/css">
.div_center
{
    text-align: center;
    margin: auto;
}
.title_deg
{
    color: white;
    padding: 40px;
    font-size: 40px;
    font-weight: bold;
}
label{
    display:inline-block;
    width:200px ;
}
.div_pad
{
   padding: 15px
}
    </style>
   @include('admin.css')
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
                <div class="div_center">
                     <!-- msg de succes-->
                <div>
                    @if(session()->has('message'))
                    <div class="alert alert-success">

                       <button type="button" class="close"  data-dismiss="alert"  aria-hidden ="true">x</button>
                       {{session()->get('message')}}
                    </div>

                    @endif

                   </div>
                    <h1 class="title_deg">Add User</h1>
                    <form action="{{url('store_user')}}" method ='Post'  enctype="multipart/form-data">
                        @csrf

                        <div class="div_pad">
                            <label for="">Nom</label>
                            <input type="text" name ="name">
                        </div>
                        <div class="div_pad">
                            <label for="">Email</label>
                            <input type="text" name ="email">
                        </div>


                        <div class="div_pad">
                            <label for="">phone</label>
                            <input type="text" name ="phone">
                        </div>
                        <div class="div_pad">
                            <label for="">address</label>
                            <input type="text" name ="address">
                        </div>




                        <div class="div_pad">
                            <label for="">CNI</label>
                            <input type="text" name ="cni">
                        </div>

                        <div class="div_pad">
                            <label for="">photo</label>
                            <input type="file" name ="photo">
                        </div>


                        <div class="div_pad">

                            <input type="submit" value ="add user" class="btn btn-info">
                        </div>
                    </form>
                   </div>

          </div>
        </div>
      </div>
       @include('admin.footer')
  </body>
</html>
