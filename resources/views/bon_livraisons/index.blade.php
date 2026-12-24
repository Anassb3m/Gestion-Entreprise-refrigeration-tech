@extends('layouts.app')
@section('title', 'Bons de livraison')
@section('content')
<x-documents :documents="$bonLivraisons" resource="bon_livraisons" heading="Bons de livraison" action="Nouveau bon"/>
@endsection
