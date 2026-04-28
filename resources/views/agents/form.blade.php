@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-6xl space-y-6">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">{{ $title }}</h1>
            <p class="text-sm text-slate-500">
                Formulaire organise en sous-formulaires, conformement au document de cadrage.
            </p>
        </div>

        <form method="POST"
            action="{{ $agent->exists ? route('agents.update', $agent) : route('agents.store') }}"
            class="space-y-6">
            @csrf
            @if ($agent->exists)
                @method('PUT')
            @endif

            @if ($errors->any())
                <div class="gesper-alert-error">{{ $errors->first() }}</div>
            @endif

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-5 text-lg font-semibold text-slate-900">SF1 - Identification</h2>
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="matricule">Matricule</label>
                        <input class="gesper-input" id="matricule" name="matricule" type="text"
                            inputmode="numeric" pattern="[0-9]+" value="{{ old('matricule', $agent->matricule) }}">
                        <p class="text-xs text-slate-500">Le matricule doit etre numerique et unique.</p>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="cle">Cle</label>
                        <input class="gesper-input" id="cle" name="cle" type="text"
                            pattern="[A-Za-z]+" value="{{ old('cle', $agent->cle) }}">
                        <p class="text-xs text-slate-500">La cle accepte uniquement des lettres alphabetiques.</p>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="nom">Nom</label>
                        <input class="gesper-input" id="nom" name="nom" type="text"
                            value="{{ old('nom', $agent->nom) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="prenoms">Prenoms</label>
                        <input class="gesper-input" id="prenoms" name="prenoms" type="text"
                            value="{{ old('prenoms', $agent->prenoms) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="sexe">Sexe</label>
                        <select class="gesper-select" id="sexe" name="sexe">
                            <option value="M" {{ old('sexe', $agent->sexe) === 'M' ? 'selected' : '' }}>M</option>
                            <option value="F" {{ old('sexe', $agent->sexe) === 'F' ? 'selected' : '' }}>F</option>
                        </select>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="date_naissance">Date de naissance</label>
                        <input class="gesper-input" id="date_naissance" name="date_naissance" type="date"
                            value="{{ old('date_naissance', optional($agent->date_naissance)->format('Y-m-d')) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="contact">Contact</label>
                        <input class="gesper-input" id="contact" name="contact" type="text"
                            value="{{ old('contact', $agent->contact) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="distinction_honorifique">Distinction honorifique</label>
                        <input class="gesper-input" id="distinction_honorifique" name="distinction_honorifique"
                            type="text" value="{{ old('distinction_honorifique', $agent->distinction_honorifique) }}">
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-5 text-lg font-semibold text-slate-900">SF2 - Categorisation</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="emploi_id">Emploi</label>
                        <select class="gesper-select" id="emploi_id" name="emploi_id">
                            <option value="">Selectionner</option>
                            @foreach ($emplois as $emploi)
                                <option value="{{ $emploi->id }}" data-enseignant="{{ (int) $emploi->enseignant }}"
                                    {{ old('emploi_id', $agent->emploi_id) == $emploi->id ? 'selected' : '' }}>
                                    {{ $emploi->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="date_integration">Date de recrutement</label>
                        <input class="gesper-input" id="date_integration" name="date_integration" type="date"
                            value="{{ old('date_integration', optional($agent->date_integration)->format('Y-m-d')) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="date_effet_emploi">Date d'effet emploi</label>
                        <input class="gesper-input" id="date_effet_emploi" name="date_effet_emploi" type="date"
                            value="{{ old('date_effet_emploi', optional($agent->date_effet_emploi)->format('Y-m-d')) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="statut_display">Statut</label>
                        <input id="statut" name="statut" type="hidden"
                            value="{{ old('statut', $agent->statut ?: ($agent->en_classe ? 'En classe' : 'Au bureau')) }}">
                        <input class="gesper-input" id="statut_display" type="text" readonly
                            value="{{ old('statut', $agent->statut ?: ($agent->en_classe ? 'En classe' : 'Au bureau')) }}">
                        <p class="text-xs text-slate-500">Le statut est renseigne automatiquement selon l'emploi.</p>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="indice_id">Indice</label>
                        <select class="gesper-select" id="indice_id" name="indice_id">
                            <option value="">Selectionner</option>
                            @foreach ($indices as $indice)
                                <option value="{{ $indice->id }}"
                                    data-age-depart-retraite="{{ optional(optional(optional($indice->echelon)->classe)->echelle)->age_depart_retraite }}"
                                    {{ old('indice_id', $agent->indice_id) == $indice->id ? 'selected' : '' }}>
                                    {{ $indice->indice }} - {{ optional($indice->echelon)->code ?? 'Sans echelon' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="fonction_id">Fonction</label>
                        <select class="gesper-select" id="fonction_id" name="fonction_id">
                            <option value="">Selectionner</option>
                            @foreach ($fonctions as $fonction)
                                <option value="{{ $fonction->id }}"
                                    {{ old('fonction_id', $agent->fonction_id) == $fonction->id ? 'selected' : '' }}>
                                    {{ $fonction->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="position_id">Position administrative</label>
                        <select class="gesper-select" id="position_id" name="position_id">
                            <option value="">Selectionner</option>
                            @foreach ($positions as $position)
                                <option value="{{ $position->id }}"
                                    {{ old('position_id', $agent->position_id) == $position->id ? 'selected' : '' }}>
                                    {{ $position->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="type_enseignement_id">Type enseignement</label>
                        <select class="gesper-select" id="type_enseignement_id" name="type_enseignement_id">
                            <option value="">Selectionner</option>
                            @foreach ($typesEnseignement as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('type_enseignement_id', $agent->type_enseignement_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->code }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500">Choix autorises : EFPT ou EG.</p>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="specialite_id">Specialite</label>
                        <select class="gesper-select" id="specialite_id" name="specialite_id">
                            <option value="">Selectionner</option>
                            @foreach ($specialites as $specialite)
                                <option value="{{ $specialite->id }}"
                                    {{ old('specialite_id', $agent->specialite_id) == $specialite->id ? 'selected' : '' }}>
                                    {{ $specialite->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0 rounded-xl border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                        <label class="inline-flex items-center gap-3 text-sm font-medium text-slate-700">
                            <input class="gesper-checkbox" id="en_classe" name="en_classe" type="checkbox" value="1"
                                {{ old('en_classe', $agent->en_classe) ? 'checked' : '' }}>
                            En classe
                        </label>
                        <p class="mt-3 text-xs text-slate-500" id="en_classe_help">
                            Pour un emploi non enseignant, le statut reste automatiquement au bureau.
                        </p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-5 text-lg font-semibold text-slate-900">SF3 - Affectation</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="niveau3_id">Niveau 3</label>
                        <select class="gesper-select" id="niveau3_id" name="niveau3_id">
                            <option value="">Selectionner</option>
                            @foreach ($niveaux3 as $niveau3)
                                <option value="{{ $niveau3->id }}"
                                    data-code="{{ $niveau3->code }}"
                                    data-localite-label="{{ $niveau3->resolved_localite_libelle }}"
                                    {{ old('niveau3_id', $agent->niveau3_id) == $niveau3->id ? 'selected' : '' }}>
                                    {{ $niveau3->code }} - {{ $niveau3->libelle }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-slate-500">Si le niveau 4 n'est pas renseigne, le niveau 3 sera utilise comme reference.</p>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="niveau4_id">Niveau 4</label>
                        <select class="gesper-select" id="niveau4_id" name="niveau4_id">
                            <option value="">Selectionner</option>
                            @foreach ($niveaux4 as $niveau4)
                                <option value="{{ $niveau4->id }}"
                                    data-niveau3-id="{{ $niveau4->niveau3_id }}"
                                    data-niveau3-code="{{ $niveau4->niveau3?->code }}"
                                    data-localite-label="{{ $niveau4->resolved_localite_libelle }}"
                                    {{ old('niveau4_id', $agent->niveau4_id) == $niveau4->id ? 'selected' : '' }}>
                                    {{ $niveau4->code }} - {{ $niveau4->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0 space-y-2 md:col-span-2">
                        <label class="gesper-label" for="localite_display">Localite</label>
                        <input class="gesper-input" id="localite_display" type="text" readonly
                            value="{{ old('localite', $agent->resolved_localite_libelle) }}">
                        <p class="text-xs text-slate-500" id="localite_help">
                            Si le code du niveau 3 ne commence pas par BF, la localite devient automatiquement Ouagadougou. Sinon, elle vient du niveau 3 ou du niveau 4.
                        </p>
                    </div>
                    <div class="min-w-0 space-y-2 md:col-span-2">
                        <label class="gesper-label" for="date_retraite">Date de depart a la retraite</label>
                        <input class="gesper-input max-w-md" id="date_retraite" name="date_retraite" type="date" readonly
                            value="{{ old('date_retraite', optional($agent->date_retraite)->format('Y-m-d')) }}">
                        <p class="text-xs text-slate-500">
                            Calculee automatiquement a partir de la date de naissance et de l'age de depart de l'echelle.
                        </p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                        <div class="grid gap-5 md:grid-cols-2">
                            <div class="min-w-0 space-y-2">
                                <label class="gesper-label" for="volume_horaire_du">Volume horaire du</label>
                                <input class="gesper-input transition disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400" id="volume_horaire_du" name="volume_horaire_du" type="number"
                                    step="0.01" value="{{ old('volume_horaire_du', $agent->volume_horaire_du) }}">
                            </div>
                            <div class="min-w-0 space-y-2">
                                <label class="gesper-label" for="volume_horaire_assure">Volume horaire assure</label>
                                <input class="gesper-input transition disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400" id="volume_horaire_assure" name="volume_horaire_assure" type="number"
                                    step="0.01" value="{{ old('volume_horaire_assure', $agent->volume_horaire_assure) }}">
                            </div>
                        </div>
                        <p class="mt-3 text-xs text-slate-500" id="volume_horaire_help">
                            Les volumes horaires sont saisissables uniquement pour les emplois enseignants.
                        </p>
                    </div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-5 text-lg font-semibold text-slate-900">SF4 - Autres</h2>
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="nb_enfants">Nombre d'enfants</label>
                        <input class="gesper-input" id="nb_enfants" name="nb_enfants" type="number" min="0"
                            value="{{ old('nb_enfants', $agent->nb_enfants ?? 0) }}">
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="allocation_familiale">Allocation familiale</label>
                        <input class="gesper-input" id="allocation_familiale" name="allocation_familiale" type="number"
                            step="0.01" value="{{ old('allocation_familiale', $agent->allocation_familiale ?? 0) }}" readonly>
                        <p class="text-xs text-slate-500">Calculee automatiquement : nombre d'enfants x 2 000.</p>
                    </div>
                    <div class="min-w-0 space-y-2">
                        <label class="gesper-label" for="exploitation_reseau">Exploitation reseau</label>
                        <input class="gesper-input" id="exploitation_reseau" name="exploitation_reseau" type="number"
                            step="0.01" value="{{ old('exploitation_reseau', $agent->exploitation_reseau ?? 0) }}">
                    </div>
                </div>
            </section>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="gesper-btn-save">Enregistrer</button>
                <a href="{{ route('base-definitive.index') }}"
                    class="inline-flex items-center rounded-lg border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Retour
                </a>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const nbEnfantsInput = document.getElementById('nb_enfants');
            const allocationFamilialeInput = document.getElementById('allocation_familiale');
            const emploiSelect = document.getElementById('emploi_id');
            const indiceSelect = document.getElementById('indice_id');
            const niveau3Select = document.getElementById('niveau3_id');
            const niveau4Select = document.getElementById('niveau4_id');
            const localiteDisplayInput = document.getElementById('localite_display');
            const enClasseCheckbox = document.getElementById('en_classe');
            const statutInput = document.getElementById('statut');
            const statutDisplayInput = document.getElementById('statut_display');
            const enClasseHelp = document.getElementById('en_classe_help');
            const dateNaissanceInput = document.getElementById('date_naissance');
            const dateRetraiteInput = document.getElementById('date_retraite');
            const volumeHoraireDuInput = document.getElementById('volume_horaire_du');
            const volumeHoraireAssureInput = document.getElementById('volume_horaire_assure');
            const volumeHoraireHelp = document.getElementById('volume_horaire_help');
            const montantParEnfant = 2000;

            function updateAllocationFamiliale() {
                const nbEnfants = Number.parseInt(nbEnfantsInput.value || '0', 10);
                const total = Math.max(0, Number.isNaN(nbEnfants) ? 0 : nbEnfants) * montantParEnfant;
                allocationFamilialeInput.value = total.toFixed(2);
            }

            function updateStatutFields() {
                const selectedOption = emploiSelect.options[emploiSelect.selectedIndex];
                const isEnseignant = selectedOption && selectedOption.dataset.enseignant === '1';

                if (!isEnseignant) {
                    enClasseCheckbox.checked = false;
                    enClasseCheckbox.disabled = true;
                    enClasseHelp.textContent = "Emploi non enseignant : l'agent est automatiquement au bureau.";
                    volumeHoraireDuInput.disabled = true;
                    volumeHoraireAssureInput.disabled = true;
                    volumeHoraireHelp.textContent = "Emploi non enseignant : les volumes horaires sont grises et non applicables.";
                } else {
                    enClasseCheckbox.disabled = false;
                    enClasseHelp.textContent = "Emploi enseignant : cochez la case si l'agent est en classe, sinon il reste au bureau.";
                    volumeHoraireDuInput.disabled = false;
                    volumeHoraireAssureInput.disabled = false;
                    volumeHoraireHelp.textContent = "Les volumes horaires sont saisissables uniquement pour les emplois enseignants.";
                }

                const statut = isEnseignant && enClasseCheckbox.checked ? 'En classe' : 'Au bureau';
                statutInput.value = statut;
                statutDisplayInput.value = statut;
            }

            function updateDateRetraite() {
                const selectedIndice = indiceSelect.options[indiceSelect.selectedIndex];
                const ageDepart = Number.parseInt(selectedIndice?.dataset.ageDepartRetraite || '', 10);
                const dateNaissance = dateNaissanceInput.value;

                if (!dateNaissance || Number.isNaN(ageDepart)) {
                    dateRetraiteInput.value = '';
                    return;
                }

                const dateRetraite = new Date(dateNaissance + 'T00:00:00');
                dateRetraite.setFullYear(dateRetraite.getFullYear() + ageDepart);
                const year = dateRetraite.getFullYear();
                const month = String(dateRetraite.getMonth() + 1).padStart(2, '0');
                const day = String(dateRetraite.getDate()).padStart(2, '0');
                dateRetraiteInput.value = `${year}-${month}-${day}`;
            }

            function syncNiveau3FromNiveau4() {
                const selectedNiveau4 = niveau4Select.options[niveau4Select.selectedIndex];
                const niveau3Id = selectedNiveau4?.dataset.niveau3Id;

                if (niveau3Id) {
                    niveau3Select.value = niveau3Id;
                }
            }

            function updateResolvedLocalite() {
                const selectedNiveau4 = niveau4Select.options[niveau4Select.selectedIndex];
                const selectedNiveau3 = niveau3Select.options[niveau3Select.selectedIndex];
                const niveau3Code = selectedNiveau4?.dataset.niveau3Code || selectedNiveau3?.dataset.code || '';
                let localite = selectedNiveau4?.dataset.localiteLabel || selectedNiveau3?.dataset.localiteLabel || '';

                if (niveau3Code && !niveau3Code.startsWith('BF')) {
                    localite = 'Ouagadougou';
                }

                localiteDisplayInput.value = localite;
            }

            updateAllocationFamiliale();
            updateStatutFields();
            updateDateRetraite();
            updateResolvedLocalite();

            nbEnfantsInput.addEventListener('input', updateAllocationFamiliale);
            emploiSelect.addEventListener('change', updateStatutFields);
            enClasseCheckbox.addEventListener('change', updateStatutFields);
            indiceSelect.addEventListener('change', updateDateRetraite);
            dateNaissanceInput.addEventListener('change', updateDateRetraite);
            dateNaissanceInput.addEventListener('input', updateDateRetraite);
            niveau3Select.addEventListener('change', function() {
                if (niveau4Select.value) {
                    const selectedNiveau4 = niveau4Select.options[niveau4Select.selectedIndex];
                    if (selectedNiveau4?.dataset.niveau3Id !== niveau3Select.value) {
                        niveau4Select.value = '';
                    }
                }
                updateResolvedLocalite();
            });
            niveau4Select.addEventListener('change', function() {
                syncNiveau3FromNiveau4();
                updateResolvedLocalite();
            });
        });
    </script>
@endsection


