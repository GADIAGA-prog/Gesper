@extends('emplois.form')

@php
$title = "Créer un emploi";
$action = route('emplois.store');
$method = 'POST';
@endphp