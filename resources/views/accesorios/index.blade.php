@extends('layouts.velzon.master')
@section('title', 'Accesorios')
@section('content_header')
    Listado Accesorios
@stop

@section('content')
    <div id="app" style="padding: 1%;">
      <div id="pagina_principal">

        <div class="card" id="div_main">
          <div class="card-header border-bottom-dashed">
              <div class="d-flex align-items-center">
                  <h3 class="card-title mb-0 flex-grow-1">Accesorios</h3>
                  <div class="flex-shrink-0">
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm btn-info" @click="SynologyTest()"><i class="fas fa-plus"></i>&nbsp;Test</button>
                    </div>
                  </div>
              </div>
          </div>

          <div class="card-body border-bottom-dashed border-bottom">
              <form>
                  <div class="row g-3">
                      <div class="col-9">
                          <div class="search-box">
                              <input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="busquedaTable()">
                              <i class="ri-search-line search-icon"></i>
                          </div> 
                      </div>
                      <!--end col-->
                      <div class="col-3">
                          <div class="row g-3">
                              <div class="col-12">
                                  <select name="" id="sel_search_estado_table" class="form-select ">
                                      <option value="start">Seleccione...</option>
                                      <option value="1">Activo</option>
                                      <option value="0">Inactivo</option>
                                  </select>
                              </div>
                          </div>
                      </div>
                  </div>
                  <!--end row-->
              </form>
          </div>
          
          <div style="padding: 1%;">
              <table id="table_accesorios" class="table dataTable table-striped mb-0" style="border-collapse: collapse; border-spacing: 0; width: 100%;visibility:hidden;">
                  <thead class="text-muted table-light">
                      <th>Código</th>
                      <th>Descripción</th>
                      <th>Referencia</th>
                      <th>Serie</th>
                      <th>Categoría</th>
                      <th>Unidad</th>
                      <th class="all"> Acciones</th>
                  </thead>
                  <tbody>
                  <tr v-for="accesorio in accesorios">
                      <td>
                          <strong class="text-info" v-text="accesorio.codigo"></strong>
                      </td>
                      <td v-text="accesorio.descripcion"></td>
                      <td>
                          <span class="text-uppercase" v-text="accesorio.referencia"></span>
                      </td>
                      <td>
                          <span class="text-uppercase" v-text="accesorio.serie"></span>
                      </td>
                      <td>
                          <span class="text-uppercase" v-text="accesorio.categoria"></span>
                      </td>
                      <td>
                          <span class="text-uppercase" v-text="accesorio.unidad"></span>
                      </td>
                      {{-- <td>
                          <span class="badge badge-soft-success" v-if="role.estado==1">Activo</span>
                          <span class="badge badge-soft-warning" v-else>Pendiente</span>
                      </td>  --}}
                      <td> 
                          <a class="link-primary" href="#!" style="margin-inline: 5px"><i class="ri-pencil-line align-middle fs-16"></i></a>
                          <a class="link-danger" href="#!" style="margin-inline: 5px"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
                      </td>
                  </tr>
                  </tbody>
              </table>
          </div>

        </div>

      </div>
    </div>
@stop

@section('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
@stop

@section('js')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
{{-- librerias externas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="/js/global.js"></script>
<script src="/js/accesorios/accesorios.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop