<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('ToDo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <a href="{{ route('to_dos.create') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm bg-green-500 hover:bg-green-700 text-white">Uusi Todo</a>
                <table class="table table-bordered"> 

                    <tbody>
                        @foreach ($todos as $todo)
                        <tr>
                            <td>
                                <a href="{{ route('to_dos.show', [$todo->id]) }}">Katso</a> 
                                <a href="{{ route('to_dos.edit', [$todo->id]) }}">Muokkaa</a> 
                                <form action=" {{ route('to_dos.destroy', [$todo->id]) }} " method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-base font-medium rounded-md shadow-sm bg-red-500 hover:bg-red-700 text-white" onclick="return confirm('Pöö')">Poista</button>
                                </form>
                            </td>
                            <td>
                                <strong>{{ $todo->nimi }}</strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
