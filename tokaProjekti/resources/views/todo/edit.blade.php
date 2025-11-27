<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('🌹🪷🌺🌸🌷🥀💐') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <form class="form bg-white p-6 border-1" action="{{ route('to_dos.update', [$toDo->id]) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="nimi" value="{{__('Nimi')}}" /> 
                        </div> 
                        <div class="md:w-1/3">
                            <x-input id="nimi" class="block mt-1 w-full" type="text" name="nimi" value="{{ $toDo->nimi }}" required autofocus/>
                        </div>
                    </div>

                    <!-- Kuvaus -->
                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="kuvaus" value="{{__('Kuvaus')}}" /> 
                        </div> 
                        <div class="md:w-1/3">
                            <x-input id="kuvaus" class="block mt-1 w-full" type="text" name="kuvaus" value="{{ $toDo->kuvaus }}" required autofocus/>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="status" value="{{__('Status')}}" />
                        </div>
                        <div class="md:w-1/3">
                            <select id="status" name="status" class="block mt-1 w-full border rounded p-2">
                                <option value="idea">idea</option>
                                <option value="toteutetaan">toteutetaan</option>
                                <option value="aloitettu">aloitettu</option>
                                <option value="tehty_50">tehty 50%</option>
                                <option value="tehty_70">tehty 70%</option>
                                <option value="valmis">valmis</option>
                                <option value="hylataan">hylätään ehdotus</option>
                                <option value="seuraava_versio">tehdään seuraavaan versioon</option>
                            </select>
                        </div>
                    </div>

                    <!-- Määräpäivä -->
                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="maara_paiva" value="{{__('Määräpäivä')}}" />
                        </div>
                        <div class="md:w-1/3">
                            <x-input id="maara_paiva" class="block mt-1 w-full" type="date" name="maara_paiva" value="{{ $toDo->maara_paiva }}"/>
                        </div>
                    </div>

                    <!-- Kiireellisyys -->
                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <x-label for="kiireellisyys" value="{{__('Kiireellisyys')}}" />
                        </div>
                        <div class="md:w-1/3">
                            <select id="kiireellisyys" name="kiireellisyys" class="block mt-1 w-full border rounded p-2" value="{{ $toDo->kiireellisyys }}">
                                <option value="ei">Ei kiirettä</option>
                                <option value="heti">heti</option>
                                <option value="eilen">eilen</option>
                            </select>
                        </div>
                    </div>

                    <div class="md:flex md:items-center mb-6">
                        <div class="md:w-1/3">
                            <button type="submit" class="px-4 py-2 text-base font-medium text-black">Tallenna muutokset</button>
                        </div>
                        
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
