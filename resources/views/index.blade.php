@extends('Layout.app')

@section('content')
<!-- Grille de produit mobile deux par rangee , tablette 2 par/rangee , mobile 1/rangee  -->
<div class="grid grid-cols-1  grid-cols-2 lg-grid-cols-4 gap-8 ">
   @forelse ($products as $product)
         <x-card-product :product="$product" /> 
   @empty
       <p>Pas de produit disponible</p>
   @endforelse
  
</div>

@endsection
