

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{route('products.create')}}"> <button class="btn btn-primary" style="float:right" >Add</button></a><br><br>

                    <table class="table" id="productTable">
                        <thead>
                            <tr>
                                <td>Name</td>
                                <td>description</td>
                                <td>Image</td>
                                <td>Action</td>
                            </tr>
                        </thead>
                        <tbody>
                             @foreach($productlist as $list)
                            <tr>
                                 <td>{{$list->name}}</td>
                             <td>{{$list->description}}</td>
                            <td>
   <img src="{{ asset('storage/'.$list->image) }}" width="100">
</td>
<td>
    <a href="{{route('products.show',$list->id)}}"> 
    <button class="btn btn-primary" >Edit</button></a>
    <form action="{{ route('products.destroy', $list->id) }}" method="POST" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger"
        onclick="return confirm('Are you sure you want to delete?')">
        Delete
    </button>
</form>

</td>
                            </tr>
                            @endforeach
                        </tr>
                        </tbody>
                            
                        
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script type="text/javascript" class="init">
    $(document).ready(function() {
        $('#productTable').DataTable();
    });
</script>