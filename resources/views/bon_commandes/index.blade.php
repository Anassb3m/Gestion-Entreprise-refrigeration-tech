@extends('layouts.app')
@section('title', 'Bons de commande')
@section('content')
<x-documents :documents="$bonCommandes" resource="bon_commandes" heading="Bons de commande" action="Nouveau bon"/>
@endsection
