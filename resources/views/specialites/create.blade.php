@extends('specialites.form')

@php
    $title = "Nouvelle Spécialité";
    $action = route('specialites.store');
    $method = 'POST';
    $item = null;
@endphp