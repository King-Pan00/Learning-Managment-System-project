@extends('layouts.app');

@section('title','students');

@section('content')

     <div class="ml-70  h-full">
          <div class="flex items-center gap-4 border-b border-base-300 pb-3">
            <a href="#" class="text-sm font-medium">All Users</a>
            <a href="#" class="text-sm font-medium">Students</a>
            <a href="#" class="text-sm font-medium">Instructors</a>

            <a href="{{ route('register')}}" class="ml-auto text-sm  text-white font-semibold bg-blue-500 px-3 py-3 rounded-2xl">+ Add User</a>
        </div>
        
          <div class="overflow-x-auto rounded-box border border-base-300">
               <table class="table table-sm">
               <thead>
                    <tr>
                         <th scope="col">Name</th>
                         <th scope="col">Email</th>
                         <th scope="col">Adress</th>
                         <th scope="col">Status</th>

                    </tr>
               </thead>
               <tbody>
                    <tr class="row-hover">
                         <td>{{ Auth::user()->name}}</td>
                         <td>{{ Auth::user()->email}}</td>
                         <td >YGN</td>
                         <td>admin</td>
                     </tr>
               </tbody>
               </table>
          </div>
     </div>  


@endsection