@extends('layouts.app')
@section('title', 'Factures')
@section('content')
<x-documents :documents="$factures" resource="factures" heading="Factures" action="Nouvelle facture"/>
@endsection
