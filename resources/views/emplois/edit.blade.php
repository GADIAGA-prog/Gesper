@extends('emplois.form')

@php
$title = "Modifier emploi";
$action = route('emplois.update',$emploi);
$method = 'PUT';
@endphp