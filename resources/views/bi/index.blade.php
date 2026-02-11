@extends('layouts.app')

@section('header')
    Pilotage de la Performance
@endsection

@section('content')
<div class="space-y-6">

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-indigo-600 flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Vue d'ensemble de l'activité</h2>
            <p class="text-gray-600 mt-2">
                Tableau de bord interactif généré via Power BI.
            </p>
        </div>
        <div class="hidden md:block">
            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded border border-yellow-300">Power BI Live</span>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden p-2">
        <div class="w-full h-[85vh] relative">
            <iframe 
                title="BI_Hunimalis" 
                width="100%" 
                height="100%" 
                src="https://app.powerbi.com/view?r=eyJrIjoiMmJhNzJmNzctZjc5Yy00MjM4LThjZTMtOTJiZjYyYTU2ZTZhIiwidCI6ImUyMWU5NzgzLWQwYTAtNDhmOC04NTBlLTBiMDgxYjQ2ZDc4OCIsImMiOjh9"
                frameborder="0" 
                allowFullScreen="true"
                class="absolute inset-0 w-full h-full ">
            </iframe>
        </div>
    </div>
</div>
@endsection