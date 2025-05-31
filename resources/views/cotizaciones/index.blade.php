@extends('layouts.velzon.master')
@section('title', 'Cotizaciones')
@section('content_header')
    Listado radicados 
@stop
@section('content')
<div id="app" style="padding: 0%;" class="">

  <comp-lista-cotizaciones></comp-lista-cotizaciones>

  
  <comp-cotizacion></comp-cotizacion>
</div>
@stop
@section('css')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link href="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/css/autoComplete.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
  <!-- quill css -->
  <link href="{{ URL::asset('build/libs/quill/quill.core.css')}}" rel="stylesheet" type="text/css" /> 
  <link href="{{ URL::asset('build/libs/quill/quill.bubble.css')}}" rel="stylesheet" type="text/css" />
  <link href="{{ URL::asset('build/libs/quill/quill.snow.css')}}" rel="stylesheet" type="text/css" />
  <!-- Layout config Js -->
  <script src="{{ URL::asset('build/js/layout.js')}}"></script>
  <!-- Bootstrap Css -->
  <link href="{{ URL::asset('build/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" />
  <!-- Icons Css -->
  <link href="{{ URL::asset('build/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
  <!-- App Css-->
  <link href="{{ URL::asset('build/css/app.min.css')}}" rel="stylesheet" type="text/css" />
  <!-- custom Css-->
  <link href="{{ URL::asset('build/css/custom.min.css')}}" rel="stylesheet" type="text/css" />
  <style>
      /* Estilo Minimalista */
    .dataTables_paginate .pagination .page-item.active .page-link {
      background-color: #f8f9fa;
      border-color: #f8f9fa;
      color: #000;
    }
    .dataTables_paginate .pagination .page-link {
      background-color: #fff;
      border: 1px solid #dee2e6;
      color: #000;
    }
    .dataTables_paginate .pagination .page-link:hover {
      background-color: #f8f9fa;
      border-color: #f8f9fa;
      color: #000;
    }
    .dataTables_paginate .pagination .page-item.disabled .page-link {
      color: #aaa;
    }
    .modal-header {
        background-color: #f3f6f9 !important;
        padding-bottom: 10px !important;
    }
    i {
        margin: 0px !important;
        padding: 0px !important;
    }
    #sel_registro_idObra {
        border-radius: 1px 0 0 1px !important;
    }
    .card-body {
        margin-left: 10px !important;
        margin-right: 10px !important;
    }
    .user-chat{
        background: none !important;
    }
    .autoComplete_wrapper>input {
        /* display: block; */
        /* width: 100%; */
        height: auto;
        padding: 0.5rem 0.9rem;
        font-size: .875rem;
        font-weight: 400;
        line-height: 1.5;
        color: var(--vz-body-color);
        background-color: var(--vz-input-bg);
        background-clip: padding-box;
        border: 1px solid var(--vz-input-border);
        border-radius: 0.25rem;
        background-image: none;
    }
    .autoComplete_wrapper > input:hover { 
        /* color: rgba(255, 122, 122, 0.8); 
          */
        color: black;
        transition: all 0.3s ease;
        -webkit-transition: all -webkit-transform 0.3s ease;
    }
    .autoComplete_wrapper {
        display: contents !important;
        position: relative !important; 
    }
    .folder-body:hover{
        background-color: #e6eff7
    }
    .iconorespuesta{   
        font-size: 2em;
        position: absolute;
    }
    .scrollable-col {
        max-height: calc(100vh - 200px); /* Puedes ajustar este valor según tus necesidades */
        overflow-y: auto;
    }
    .centered-text {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: gray;
        font-size: 24px; /* Puedes ajustar el tamaño según lo necesites */
    }

    .folder,.subfolder {
        list-style: none; /* Elimina las viñetas de los elementos li */
        padding: 0; /* Elimina el relleno predeterminado de la lista */
    }

    .scrollable-table {
        max-height: 300px;
        overflow-y: auto;
        display: block;
    }

    .page-content {
      padding-inline: 0px !important;
    }
  </style>

  <style>
    td.editing { /* opcional: distinguir la celda en edición */
      background: #f8f9fa;
    }
    .floating-input {
      position: absolute;
      z-index: 1000;
      width: 240px;             /* ancho fijo que desees */
      height: 40px; 
      padding: 4px 8px;
      font-size: 14px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .floating-input:focus {
      outline: none;
      border-color: #bbbbbb;
      box-shadow: 0 0 4px rgba(196, 196, 196, 0.6);
    }
  </style>



  <style>
    /* --- SOLO para el campo .priority-cell --- */
    .priority-cell {
      position: relative;
      cursor: pointer;
      overflow: visible;
    }

    .priority-cell .priority-dropdown {
      display: none;
      position: absolute;
      top: 100%; left: 0;
      width: 220px;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-top: 4px;
      z-index: 10;
    }
    .priority-cell .priority-dropdown.show { display: block; }

    /* Input*/
    .priority-cell .priority-dropdown input {
      width:100%; box-sizing:border-box;
      border:none; border-bottom:1px solid #eee;
      padding:8px; font-size:14px;
    }
    .priority-cell .priority-dropdown input:focus {
      outline:none; background:#f9f9f9;
    }

    /* Cabecera */
    .priority-cell .priority-dropdown .header {
      font-size:12px; padding:6px 8px;
      border-bottom:1px solid #eee; color:#666;
    }

    /* Opciones */
    .priority-cell .priority-dropdown ul {
      list-style:none; margin:0; padding:0;
      max-height:160px; overflow-y:auto;
    }
    .priority-cell .priority-dropdown li {
      display:flex; align-items:center;
      padding:6px 8px; cursor:pointer;
    }
    .priority-cell .priority-dropdown li:hover {
      background:#f2f8ff;
    }
    .priority-cell .priority-dropdown li .dot {
      width:10px; height:10px; border-radius:50%;
      margin-right:8px; flex-shrink:0;
    }
    .priority-cell .priority-dropdown li .label {
      font-size:14px; color:#333;
    }
    .priority-cell .priority-dropdown li.hidden {
      display:none;
    }

  </style>
@stop
@section('js')
  <script src="{{ URL::asset('build/libs/@tarekraafat/autocomplete.js/autoComplete.min.js') }}"></script>
  <script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
  <!-- chat init js -->
  <script src="{{ URL::asset('build/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script> 
  <script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js')}}"></script>
  <script src="{{ URL::asset('build/js/app.js')}}"></script>
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  {{-- librerias externas --}}
  <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
  crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>

  <!-- 2. SortableJS (requisito de vuedraggable) -->
  <script src="https://unpkg.com/sortablejs@1.14.0/Sortable.min.js"></script>
  <!-- 3. Vue Draggable v2.x para Vue2 -->
  <script src="https://unpkg.com/vuedraggable@2.24.3/dist/vuedraggable.umd.min.js"></script> 

  <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
  integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
  crossorigin="anonymous"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="/js/global.js"></script>
  <script src="{{ mix('js/app.js') }}"></script>

  <script src="/js/cotizaciones/componentes/comp-cotizacion-form-info-general.js"></script>
  <script src="/js/cotizaciones/componentes/comp-cotizacion-item-line.js"></script>
  <script src="/js/cotizaciones/componentes/comp-cotizacion-items.js"></script>
  <script src="/js/cotizaciones/componentes/comp-items.js"></script>
  <script src="/js/cotizaciones/componentes/comp-lista-cotizaciones.js"></script>
  <script src="/js/cotizaciones/componentes/comp-cotizacion.js"></script>
  <script src="/js/cotizaciones/cotizaciones.js"></script>

  <script>
    Vue.component('draggable', window['vuedraggable'])

    let activeTd = null;
    let origText = '';

    document.querySelectorAll('td.editable').forEach(td => {
      td.addEventListener('click', e => {
        e.stopPropagation();
        // Si ya hay un input abierto, cerrarlo primero
        if (activeTd) commitEdit();

        startEdit(td);
      });
    });

    document.addEventListener('click', e => {
      if (activeTd && !e.target.classList.contains('floating-input')) {
        commitEdit();
      }
    });

    function startEdit(td) {
      activeTd = td;
      origText = td.textContent.trim();
      td.classList.add('editing');

      const rect = td.getBoundingClientRect();
      const input = document.createElement('input');
      input.type = 'text';
      input.value = origText;
      input.className = 'floating-input';

      // posición absoluta respecto al viewport
      input.style.top  = (window.scrollY + rect.top) + 'px';
      input.style.left = (window.scrollX + rect.left) + 'px';

      document.body.appendChild(input);
      input.focus();

      // eventos de finalización
      input.addEventListener('blur', commitEdit);
      input.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
          commitEdit();
        }
        if (e.key === 'Escape') {
          cancelEdit();
        }
      });
    }

    function commitEdit() {
      if (!activeTd) return;
      const input = document.querySelector('.floating-input');
      const newValue = input.value.trim();
      // reemplaza texto en la celda
      activeTd.textContent = newValue !== '' ? newValue : origText;
      cleanup();
    }

    function cancelEdit() {
      if (!activeTd) return;
      activeTd.textContent = origText;
      cleanup();
    }

    function cleanup() {
      const input = document.querySelector('.floating-input');
      if (input) document.body.removeChild(input);
      activeTd.classList.remove('editing');
      activeTd = null;
      origText = '';
    }
  </script>


<script>
  // SOLO para celdas .priority-cell
  document.querySelectorAll('td.priority-cell').forEach(td => {
    const dd = td.querySelector('.priority-dropdown');
    const input = dd.querySelector('input');
    const items = dd.querySelectorAll('li');

    td.addEventListener('click', e => {
      e.stopPropagation();
      // cerrar cualquier otro
      document.querySelectorAll('.priority-dropdown.show').forEach(d => d.classList.remove('show'));
      dd.classList.toggle('show');
      input.value = '';
      filterItems('');
      input.focus();
    });

    input.addEventListener('input', ()=> filterItems(input.value));

    function filterItems(text) {
      const q = text.trim().toLowerCase();
      items.forEach(li => {
        const lbl = li.querySelector('.label').textContent.toLowerCase();
        li.classList.toggle('hidden', !lbl.includes(q));
      });
    }

    items.forEach(li => li.addEventListener('click', ()=>{
      td.firstChild.textContent = li.dataset.value;
      dd.classList.remove('show');
    }));
  });

  // cerrar al clicar fuera (solo afecta dropdowns de .priority-cell)
  document.addEventListener('click', e => {
      if (!e.target.closest('td.priority-cell')) {
        document.querySelectorAll('td.priority-cell .priority-dropdown.show')
          .forEach(dd => dd.classList.remove('show'));
      }
    });

</script>

@stop
