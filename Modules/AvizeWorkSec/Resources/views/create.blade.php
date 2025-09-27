@extends('adminlte::page')

@section('title', 'Adaugă Aviz PMO/SN | Pro-Manager')

@section('content_header')
    <h1>
        <i class="fas fa-plus"></i> Adaugă Aviz PMO/SN
    </h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Formular Aviz PMO/SN</h3>
        </div>
        
        <form action="{{ route('avizeworksec.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <h4 class="text-primary mb-4">
                    <i class="fas fa-briefcase"></i> Date Aviz PMO/SN
                </h4>
                
                <div class="row">
                    <!-- Informații client și aviz -->
                    <div class="col-md-6">
                        <h5 class="text-secondary mb-3">
                            <i class="fas fa-user"></i> Date Client și Aviz
                        </h5>
                        
                        <div class="form-group">
                            <label for="client_id">idclient</label>
                            <select name="client_id" id="client_id" class="form-control @error('client_id') is-invalid @enderror" required>
                                <option value="">Selectează clientul</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                        {{ $client->last_name }} {{ $client->first_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('client_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="issue_date">dataaviz <span class="text-danger">*</span></label>
                            <input type="date" name="issue_date" id="issue_date" 
                                   class="form-control @error('issue_date') is-invalid @enderror" 
                                   value="{{ old('issue_date', date('Y-m-d')) }}" required>
                            @error('issue_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="number">nraviz</label>
                            <input type="text" name="number" id="number" 
                                   class="form-control @error('number') is-invalid @enderror" 
                                   value="{{ old('number') }}" readonly>
                            @error('number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="numar_sedinte">numar_sedinte</label>
                            <input type="number" name="numar_sedinte" id="numar_sedinte" 
                                   class="form-control @error('numar_sedinte') is-invalid @enderror" 
                                   value="{{ old('numar_sedinte') }}">
                            @error('numar_sedinte')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="timbre">timbre</label>
                            <input type="text" name="timbre" id="timbre" 
                                   class="form-control @error('timbre') is-invalid @enderror" 
                                   value="{{ old('timbre') }}">
                            @error('timbre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Evaluare și specialitate -->
                    <div class="col-md-6">
                        <h5 class="text-success mb-3">
                            <i class="fas fa-clipboard-check"></i> Evaluare și Specialitate
                        </h5>
                        
                        <div class="form-group">
                            <label>apt_inapt</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="apt_inapt" id="apt" value="apt" {{ old('apt_inapt', 'apt') == 'apt' ? 'checked' : '' }}>
                                <label class="form-check-label" for="apt">Apt</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="apt_inapt" id="inapt" value="inapt" {{ old('apt_inapt') == 'inapt' ? 'checked' : '' }}>
                                <label class="form-check-label" for="inapt">Inapt</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>specialitatea <span class="text-danger">*</span></label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="specialitatea" id="pmo" value="PMO" {{ old('specialitatea', 'PMO') == 'PMO' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="pmo">PMO</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="specialitatea" id="sn" value="SN" {{ old('specialitatea') == 'SN' ? 'checked' : '' }}>
                                <label class="form-check-label" for="sn">SN</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="specialitatea" id="clinic" value="CLINIC" {{ old('specialitatea') == 'CLINIC' ? 'checked' : '' }}>
                                <label class="form-check-label" for="clinic">CLINIC</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="alteconcluzii">alteconcluzii</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="alteconcluzii" id="alteconcluzii" {{ old('alteconcluzii') ? 'checked' : '' }}>
                                <label class="form-check-label" for="alteconcluzii">Alte</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="evaluare_select">evaluare_select</label>
                            <select name="evaluare_select" id="evaluare_select" class="form-control">
                                <option value="">Selectează evaluarea</option>
                                <option value="alta_evaluare" {{ old('evaluare_select') == 'alta_evaluare' ? 'selected' : '' }}>Alta evaluare</option>
                                <option value="evaluare_standard" {{ old('evaluare_select') == 'evaluare_standard' ? 'selected' : '' }}>Evaluare standard</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <!-- Informații companie -->
                    <div class="col-md-6">
                        <h5 class="text-warning mb-3">
                            <i class="fas fa-building"></i> Informații Companie
                        </h5>
                        
                        <div class="form-group">
                            <label for="company_name">Nume Companie <span class="text-danger">*</span></label>
                            <input type="text" name="company_name" id="company_name" 
                                   class="form-control @error('company_name') is-invalid @enderror" 
                                   value="{{ old('company_name') }}" required>
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="company_address">Adresa Companie <span class="text-danger">*</span></label>
                            <textarea name="company_address" id="company_address" rows="3" 
                                      class="form-control @error('company_address') is-invalid @enderror" required>{{ old('company_address') }}</textarea>
                            @error('company_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="company_cui">CUI <span class="text-danger">*</span></label>
                            <input type="text" name="company_cui" id="company_cui" 
                                   class="form-control @error('company_cui') is-invalid @enderror" 
                                   value="{{ old('company_cui') }}" required>
                            @error('company_cui')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_contact_person">Persoană de Contact</label>
                                    <input type="text" name="company_contact_person" id="company_contact_person" 
                                           class="form-control @error('company_contact_person') is-invalid @enderror" 
                                           value="{{ old('company_contact_person') }}">
                                    @error('company_contact_person')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_phone">Telefon</label>
                                    <input type="text" name="company_phone" id="company_phone" 
                                           class="form-control @error('company_phone') is-invalid @enderror" 
                                           value="{{ old('company_phone') }}">
                                    @error('company_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="company_email">Email</label>
                            <input type="email" name="company_email" id="company_email" 
                                   class="form-control @error('company_email') is-invalid @enderror" 
                                   value="{{ old('company_email') }}">
                            @error('company_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informații psiholog -->
                    <div class="col-md-6">
                        <h5 class="text-info mb-3">
                            <i class="fas fa-user-md"></i> Informații Psiholog
                        </h5>
                        
                        <div class="form-group">
                            <label for="psychologist_name">Nume Psiholog <span class="text-danger">*</span></label>
                            <input type="text" name="psychologist_name" id="psychologist_name" 
                                   class="form-control @error('psychologist_name') is-invalid @enderror" 
                                   value="{{ old('psychologist_name', auth()->user()->name) }}" required>
                            @error('psychologist_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="psychologist_license_number">Număr Licență</label>
                            <input type="text" name="psychologist_license_number" id="psychologist_license_number" 
                                   class="form-control @error('psychologist_license_number') is-invalid @enderror" 
                                   value="{{ old('psychologist_license_number') }}">
                            @error('psychologist_license_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="psychologist_signature_date">Data Semnăturii <span class="text-danger">*</span></label>
                            <input type="date" name="psychologist_signature_date" id="psychologist_signature_date" 
                                   class="form-control @error('psychologist_signature_date') is-invalid @enderror" 
                                   value="{{ old('psychologist_signature_date', date('Y-m-d')) }}" required>
                            @error('psychologist_signature_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <!-- Concluzii detaliate -->
                    <div class="col-12">
                        <h5 class="text-dark mb-3">
                            <i class="fas fa-clipboard-list"></i> Concluzii Detaliate
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="invederea">invederea <span class="text-danger">*</span></label>
                                    <textarea name="invederea" id="invederea" rows="4" 
                                              class="form-control @error('invederea') is-invalid @enderror" required>{{ old('invederea') }}</textarea>
                                    @error('invederea')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="concluziiinapt">concluziiinapt</label>
                                    <textarea name="concluziiinapt" id="concluziiinapt" rows="4" 
                                              class="form-control @error('concluziiinapt') is-invalid @enderror">{{ old('concluziiinapt') }}</textarea>
                                    @error('concluziiinapt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="concluziiapt">concluziiapt</label>
                                    <textarea name="concluziiapt" id="concluziiapt" rows="4" 
                                              class="form-control @error('concluziiapt') is-invalid @enderror">{{ old('concluziiapt') }}</textarea>
                                    @error('concluziiapt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="observations">observatii</label>
                                    <textarea name="observations" id="observations" rows="4" 
                                              class="form-control @error('observations') is-invalid @enderror">{{ old('observations') }}</textarea>
                                    @error('observations')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="recommendations">recomandari</label>
                                    <textarea name="recommendations" id="recommendations" rows="4" 
                                              class="form-control @error('recommendations') is-invalid @enderror">{{ old('recommendations') }}</textarea>
                                    @error('recommendations')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <!-- Detalii contract -->
                    <div class="col-12">
                        <h5 class="text-info mb-3">
                            <i class="fas fa-file-contract"></i> Detalii Contract
                        </h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="datacontract">datacontract <span class="text-danger">*</span></label>
                                    <input type="date" name="datacontract" id="datacontract" 
                                           class="form-control @error('datacontract') is-invalid @enderror" 
                                           value="{{ old('datacontract', date('Y-m-d')) }}" required>
                                    @error('datacontract')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nrcontr">nrcontr</label>
                                    <input type="text" name="nrcontr" id="nrcontr" 
                                           class="form-control @error('nrcontr') is-invalid @enderror" 
                                           value="{{ old('nrcontr') }}">
                                    @error('nrcontr')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pret_per_sedinta">pret_per_sedinta</label>
                                    <input type="number" name="pret_per_sedinta" id="pret_per_sedinta" 
                                           class="form-control @error('pret_per_sedinta') is-invalid @enderror" 
                                           value="{{ old('pret_per_sedinta') }}" step="0.01">
                                    @error('pret_per_sedinta')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="obiectul_contractului">obiectul_contractului</label>
                                    <textarea name="obiectul_contractului" id="obiectul_contractului" rows="4" 
                                              class="form-control @error('obiectul_contractului') is-invalid @enderror">{{ old('obiectul_contractului') }}</textarea>
                                    @error('obiectul_contractului')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="durata_contractului">durata_contractului</label>
                                    <textarea name="durata_contractului" id="durata_contractului" rows="4" 
                                              class="form-control @error('durata_contractului') is-invalid @enderror">{{ old('durata_contractului') }}</textarea>
                                    @error('durata_contractului')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('avizeworksec.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Înapoi
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvează Aviz
                    </button>
                </div>
            </div>
        </form>
    </div>
@stop
