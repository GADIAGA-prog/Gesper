@extends('specialites.form')

@php
    $title = "Modifier Spécialité";
    $action = route('specialites.update', $specialite);
    $method = 'PUT';
    $item = $specialite;
@endphp