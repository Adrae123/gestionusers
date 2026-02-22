<!DOCTYPE html>
<html>
  <head>
   @include('admin.css')
   <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   <style type="text/css">
    .div_center
    {
        text-align: center;
        margin: auto;
    }
    .cat_label
    {
        font-size: 30px;
        font-weight: bold;
        padding: 30px;
        color: white;
    }
    .center
    {
        margin: auto;
        width: 50% ;
        text-align: center;
        margin-top: 50px ;
        border: 1 px solid white ;
    }
    th
    {
        background-color: skyblue ;
        padding: 10px;
    }
    tr{
        border:  1px solid white;
        padding: 10px;
    }
   </style>
  </head>
  <body>
  @include('admin.header')
    <div class="d-flex align-items-stretch">
      <!-- Sidebar Navigation-->
    @include('admin.sidebar')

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
                <h1 class="cat_label">Add category</h1>
                <!--pour ajouter -->
                <form action="{{url('add_category')}}" method="Post">
                    @csrf
                    <span style="padding-right :15px">
                     <label>
                        category Name
                     </label>
                     <input type="text" name="category" required>
                     <input class="btn btn-primary" type="submit" value="Add category">
                    </span>
                </form>
                <div>
                    <table class="center">
                        <tr>
                            <th>Category Name</th>
                            <th>Action</th>
                        </tr>
                       @foreach ($data as $data)
                        <tr>
                            <td>{{$data->cat_title}}</td>
                            <td>
                                <a  class="btn btn-inf" href="{{url('edit_category',$data->id)}}">Update</a>

                                <a onclick="confirmation(event)" class="btn btn-danger" href="{{url('cat_delete',$data->id)}}">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>

        </div>
        </div>
        </div>

       @include('admin.footer')
    <script type="text/javascript">
       function confirmation(ev){
        ev.preventDefault();
        var urlToRedirect = ev.currentTarget.getAttribute('href'r);
        console.log(urlToRedirect);
        swal({
            title:"are you sure to delete this",
            text :"you will not be able to revert this",
            icon :"warning",
            buttons : true,
            dangerMode : true,
        })
        .then((willCancel)=> {
            if(willCancel){
                window.location.href = urlToRedirect;
            }
        });
       }


     </script>
  </body>
</html>
