@extends('layouts.app')
@section('title', 'Devis')
@section('content')
<x-documents :documents="$devis" resource="devis" heading="Devis" action="Nouveau devis"/>
@endsection
