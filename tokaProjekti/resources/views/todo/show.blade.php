<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('SYGAU') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <table>
                    <tbody>
                        <tr>
                            <td>
                                <div class="flex flex-wrap -mx-2">
                                    <div class="w-1/2 px-2 mb-4">
                                        <div class="border rounded p-3 bg-white shadow-sm">
                                            <div class="text-xs text-gray-500">Nimi</div>
                                            <div class="font-medium text-gray-800">{{ $toDo->nimi }}</div>
                                        </div>
                                    </div>

                                    <div class="w-1/2 px-2 mb-4">
                                        <div class="border rounded p-3 bg-white shadow-sm">
                                            <div class="text-xs text-gray-500">Status</div>
                                            <div class="font-medium text-gray-800">{{ $toDo->status }}</div>
                                        </div>
                                    </div>

                                    <div class="w-1/2 px-2 mb-4">
                                        <div class="border rounded p-3 bg-white shadow-sm">
                                            <div class="text-xs text-gray-500">Määräpäivä</div>
                                            <div class="font-medium text-gray-800">{{ $toDo->maara_paiva }}</div>
                                        </div>
                                    </div>

                                    <div class="w-1/2 px-2 mb-4">
                                        <div class="border rounded p-3 bg-white shadow-sm">
                                            <div class="text-xs text-gray-500">Kiireellisyys</div>
                                            <div class="font-medium text-gray-800">{{ $toDo->kiireellisyys }}</div>
                                        </div>
                                    </div>

                                    <div class="w-full px-2">
                                        <div class="border rounded p-3 bg-white shadow-sm">
                                            <div class="text-xs text-gray-500">Kuvaus</div>
                                            <div class="text-gray-700 whitespace-pre-line">{{ $toDo->kuvaus }}</div>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-4">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
