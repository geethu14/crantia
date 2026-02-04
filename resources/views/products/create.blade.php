<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Subjects') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    
                         <form action="{{route('products.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                        <label> Name</label><br>
                        <input type="text" name="name" required class="form-control"><br>
                         <label> description</label><br>
                        <textarea name="description" required class="form-control"></textarea><br>
                        

                        <label> Image</label><br>
                        <input type="file" name="image" class="form-control"><br>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                
                </div>

                
            </div>
        </div>
    </div>
</x-app-layout>

