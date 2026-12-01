<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <!-- Dark Logo-->
        <a href="#!" class="logo logo-dark">
            <span class="logo-sm">
                <img src="{{ URL::asset('storage/imagenes/IconoSkala.png') }}" alt="" height="25"
                    style="margin-left: 5px">
                {{-- <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="22"> --}}
                {{-- <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="22"> --}}
            </span>
            <span class="logo-lg" style="text-align: center">
                {{-- <img src="{{ URL::asset('build/images/logo-dark.png') }}" alt="" height="17"> --}}
                <img src="{{ URL::asset('storage/imagenes/logoSkala.png') }}" alt="" height="40"
                    style="margin-left: 30px">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="index" class="logo logo-light">
            <span class="logo-sm">
                {{-- <img src="{{ URL::asset('build/images/logo-sm.png') }}" alt="" height="22"> --}}
                {{-- <img style="margin-left: 30px" src="@if (Auth::user()->imgLogoEmpresa != ''){{Auth::user()->imgLogoEmpresa}} @else{{ URL::asset('storage/imagenes/WhatsApp_Im…023-04-03_at_8.18.58_AM-556435433_1680527960.jpeg')}} @endif" alt="" height="17"> --}}
            </span>
            <span class="logo-lg">

                {{-- <img src="@if (Auth::user()->imgLogoEmpresa != ''){{Auth::user()->imgLogoEmpresa}} @else{{ URL::asset('storage/imagenes/WhatsApp_Im…023-04-03_at_8.18.58_AM-556435433_1680527960.jpeg')}} @endif" alt="" height="50"> --}}
                {{-- <img src="@if (Auth::user()->imgLogoEmpresa != ''){{Auth::user()->imgLogoEmpresa}} @else{{ URL::asset('storage/imagenes/WhatsApp_Im…023-04-03_at_8.18.58_AM-556435433_1680527960.jpeg')}} @endif" alt="" height="50"> --}}
                {{-- <img src="{{ URL::asset('storage/WhatsApp_Image_2023-04-03_at_8.18.58_AM-425188394_1680527973.jpg') }}" alt="" height="17"> --}}

            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">

                @if (
                    !Auth::user()->hasRole('supervisor_siso') &&
                        !Auth::user()->hasRole('gestion_humana') &&
                        !Auth::user()->hasRole('ensamble') &&
                        !Auth::user()->hasRole('encargado_post_venta'))
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="home">
                            <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                        </a>
                    </li>
                @endif
                @auth
                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('contratacion') ||
                            Auth::user()->hasRole('juridica') ||
                            Auth::user()->hasRole('asesor') ||
                            Auth::user()->hasRole('presupuestos') ||
                            Auth::user()->hasRole('jefe_desarrollo') ||
                            Auth::user()->hasRole('asistentecomercial') ||
                            Auth::user()->hasRole('compras') ||
                            Auth::user()->hasRole('contabilidad') ||
                            Auth::user()->hasRole('supervisorObra') ||
                            Auth::user()->hasRole('coordinador_obra') ||
                            Auth::user()->hasRole('comprasVidrioPaneles') ||
                            Auth::user()->hasRole('comprasAccesoriosPerfiles') ||
                            Auth::user()->hasRole('direccionCalidad') ||
                            Auth::user()->hasRole('directorobra') ||
                            Auth::user()->hasRole('residente_obra') ||
                            Auth::user()->hasRole('api') ||
                            Auth::user()->hasRole('auditoria') ||
                            Auth::user()->hasRole('asistenteproduccion') ||
                            Auth::user()->hasRole('encargado_post_venta')
                        )
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="contratos">
                                <i class="ri-stack-line"></i> <span>Contratos</span>
                            </a>
                        </li>
                    @endif

                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('asesor') ||
                            Auth::user()->hasRole('asistentecomercial') ||
                            Auth::user()->hasRole('controlalistamiento') ||
                            Auth::user()->hasRole('supervisorObra') ||
                            Auth::user()->hasRole('coordinador_obra') ||
                            Auth::user()->hasRole('directorTecnicoArketipo') ||
                            Auth::user()->hasRole('directorobra') ||
                            Auth::user()->hasRole('residente_obra') ||
                            Auth::user()->hasRole('encargado_post_venta'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="radicacion">
                                <i class=" ri-file-edit-line fs-23"></i> <span>Radicación</span>
                            </a>
                        </li>
                    @endif

                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('compras') ||
                            Auth::user()->hasRole('almacen') ||
                            Auth::user()->hasRole('comprasVidrioPaneles') ||
                            Auth::user()->hasRole('comprasAccesoriosPerfiles') ||
                            Auth::user()->hasRole('almacenAccesorios') ||
                            Auth::user()->hasRole('almacenPerfiles') ||
                            Auth::user()->hasRole('almacen_aluminio') ||
                            Auth::user()->hasRole('almacenVidrios') ||
                            Auth::user()->hasRole('almacenPaneles') ||
                            Auth::user()->hasRole('supervisor_vidrio'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="radicacion-compras">
                                <i class=" ri-file-edit-line fs-23"></i> <span>Compras</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('residente_obra') ||
                            Auth::user()->hasRole('supervisorObra') ||
                            Auth::user()->hasRole('directorobra') ||
                            Auth::user()->id == 90 ||
                            Auth::user()->id == 377 ||
                            Auth::user()->id == 107
                            || Auth::user()->id == 57
                            || Auth::user()->id == 85
                            || Auth::user()->hasRole('encargado_post_venta'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="menu-seleccionar-obra">
                                <i class="ri-survey-line "></i> <span>Ingreso Personal</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('lideringenieria') ||
                            Auth::user()->hasRole('ingenieria') ||
                            Auth::user()->hasRole('auxiliaringenieria') ||
                            Auth::user()->hasRole('liderproduccion') ||
                            Auth::user()->hasRole('asistenteproduccion') ||
                            Auth::user()->hasRole('jefe_desarrollo') ||
                            Auth::user()->hasRole('asistentecomercial'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="ingenierias">
                                <i class="las la-hard-hat fs-23"></i> <span>Ingeniería</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('liderproduccion') || Auth::user()->hasRole('asistenteproduccion') ||  Auth::user()->hasRole('despachador'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="remisiones">
                                <i class="las la-hard-hat fs-23"></i> <span>Remisiones</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('gestion_humana') || Auth::user()->hasRole('admin'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#asistencia-obras" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="sidebarApps">
                                <i class="ri ri-group-line"></i> <span>Asistencia Obras</span>
                            </a>
                            <div class="collapse menu-dropdown" id="asistencia-obras">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="menu-seleccionar-obra" class="nav-link">Ingreso Personal</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="asistencia-obras" class="nav-link">Asistencia Obras</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="personal" class="nav-link">Personal</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="cargos" class="nav-link">Cargos</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="empresas" class="nav-link">Empresas</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('liderproduccion') || Auth::user()->hasRole('asistenteproduccion'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarProgramacionProduccion" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="sidebarProgramacionProduccion">
                                <i class="ri-calendar-check-line"></i> <span>Programación</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarProgramacionProduccion">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="programacion-produccion" class="nav-link">Programación</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="capacidad-instalada" class="nav-link">Capacidad</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('liderproduccion') ||
                            Auth::user()->hasRole('asistenteproduccion') ||
                            Auth::user()->hasRole('auxiliarlogistico') ||
                            Auth::user()->hasRole('direccionCalidad') ||
                            Auth::user()->hasRole('troquelador') ||
                            Auth::user()->hasRole('asistenteproduccion') ||
                            Auth::user()->hasRole('supervisor_pintura') ||
                            Auth::user()->hasRole('pintura') ||
                            Auth::user()->hasRole('supervisor_corte') ||
                            Auth::user()->hasRole('cortador') ||
                            Auth::user()->hasRole('corte') ||
                            Auth::user()->hasRole('compras') ||
                            Auth::user()->hasRole('supervisor_metalmecanica') ||
                            Auth::user()->hasRole('almacen_aluminio') ||
                            Auth::user()->hasRole('supervisor_ensamble') ||
                            Auth::user()->hasRole('supervisor_vidrio') ||
                            Auth::user()->hasRole('supervisor_calidad') ||
                            Auth::user()->hasRole('ensamble') ||
                            Auth::user()->hasRole('vidrio') ||
                            Auth::user()->hasRole('asistenteCalidad') ||
                            Auth::user()->hasRole('auditoriaProduccion'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarApps2" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="sidebarApps">
                                <i class="mdi mdi-hammer-screwdriver"></i> <span>Producción</span>
                            </a>

                            <div class="collapse menu-dropdown" id="sidebarApps2">
                                <ul class="nav nav-sm flex-column">
                                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('direccionCalidad') || Auth::user()->hasRole('asistenteCalidad') || Auth::user()->hasRole('asistenteproduccion') || Auth::user()->hasRole('liderproduccion'))
                                        <li class="nav-item">
                                            <a href="tipos-etiquetas" class="nav-link">Tipos Etiquetas</a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin'))
                                        <li class="nav-item">
                                            <a href="controlPlanta" class="nav-link">Producción</a>
                                        </li>
                                    @endif
                                    @if (
                                        !Auth::user()->hasRole('supervisor_pintura') &&
                                            !Auth::user()->hasRole('pintura') &&
                                            !Auth::user()->hasRole('supervisor_corte') &&
                                            !Auth::user()->hasRole('cortador') &&
                                            !Auth::user()->hasRole('corte') &&
                                            !Auth::user()->hasRole('almacen_aluminio') &&
                                            !Auth::user()->hasRole('supervisor_vidrio') &&
                                            !Auth::user()->hasRole('supervisor_calidad') &&
                                            !Auth::user()->hasRole('ensamble') &&
                                            !Auth::user()->hasRole('vidrio') &&
                                            !Auth::user()->hasRole('auditoriaProduccion'))
                                        <li class="nav-item">
                                            <a class="nav-link k" href="radicacion_produccion">
                                                Radicados
                                            </a>
                                        </li>
                                    @endif
                                    @if (
                                        !Auth::user()->hasRole('compras') &&
                                            !Auth::user()->hasRole('supervisor_pintura') &&
                                            !Auth::user()->hasRole('pintura') &&
                                            !Auth::user()->hasRole('almacen_aluminio') &&
                                            !Auth::user()->hasRole('supervisor_vidrio') &&
                                            !Auth::user()->hasRole('supervisor_calidad') &&
                                            !Auth::user()->hasRole('ensamble') &&
                                            !Auth::user()->hasRole('vidrio'))
                                        <li class="nav-item">
                                            <a class="nav-link k" href="base-ordenes-produccion">
                                                Base ordenes
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('asistenteproduccion') || Auth::user()->hasRole('admin'))
                                        <li class="nav-item">
                                            <a href="produccion-sistemas" class="nav-link">Sistemas</a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('asistenteCalidad') ||
                                            Auth::user()->hasRole('direccionCalidad') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion'))
                                        <li class="nav-item">
                                            <a href="formulario-calidad" class="nav-link">Formulario Calidad</a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('supervisor_pintura') ||
                                            Auth::user()->hasRole('pintura') ||
                                            Auth::user()->hasRole('compras') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('almacen_aluminio') ||
                                            Auth::user()->hasRole('liderproduccion') ||
                                            Auth::user()->hasRole('direccionCalidad') ||
                                            Auth::user()->hasRole('asistenteCalidad'))
                                        <li class="nav-item">
                                            <a class="nav-link k" href="control-pintura">
                                                Control Pintura
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('supervisor_corte') ||
                                            Auth::user()->hasRole('corte') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion') ||
                                            Auth::user()->hasRole('troquelador'))
                                        <li class="nav-item">
                                            <a class="nav-link k" href="control-corte">
                                                Control Corte
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('troquelador') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion'))
                                        <li class="nav-item">
                                            <a class="nav-link k" href="control-troquelado">
                                                Control Troquelado
                                            </a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('supervisor_vidrio') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion') ||
                                            Auth::user()->hasRole('vidrio') ||
                                            Auth::user()->hasRole('direccionCalidad') ||
                                            Auth::user()->hasRole('asistenteCalidad'))
                                        <li class="nav-item">
                                            <a href="control-vidrio" class="nav-link">Control Vidrio</a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('supervisor_ensamble') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion') ||
                                            Auth::user()->hasRole('ensamble'))
                                        <li class="nav-item">
                                            <a href="control-ensamble" class="nav-link">Control Ensamble</a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('supervisor_silicona') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion') ||
                                            Auth::user()->hasRole('supervisor_ensamble'))
                                        <li class="nav-item">
                                            <a href="control-silicona" class="nav-link">Control Silicona</a>
                                        </li>
                                    @endif
                                    @if (Auth::user()->hasRole('admin') ||
                                            Auth::user()->hasRole('supervisor_calidad') ||
                                            Auth::user()->hasRole('asistenteproduccion') ||
                                            Auth::user()->hasRole('liderproduccion') ||
                                            Auth::user()->hasRole('direccionCalidad') ||
                                            Auth::user()->hasRole('asistenteCalidad') ||
                                            Auth::user()->hasRole('supervisor_ensamble'))
                                        <li class="nav-item">
                                            <a href="control-calidad" class="nav-link">Control Calidad</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#liquidacion_mano_obra" data-bs-toggle="collapse"
                                role="button" aria-expanded="false" aria-controls="sidebarApps">
                                <i class="ri-briefcase-line"></i> <span>Liq. Mano Obra</span>
                            </a>
                            <div class="collapse menu-dropdown" id="liquidacion_mano_obra">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="liquidacion-mano-obra" class="nav-link">Liquidación</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="listas-precios" class="nav-link">Listas Precios</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="items-sap" class="nav-link">Items SAP</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="unidades-medidas" class="nav-link">Unidades Medidas</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="categorias" class="nav-link">Categorías</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="produccion-lineas" class="nav-link">Líneas</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="produccion-familias" class="nav-link">Familias</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="produccion-sistemas" class="nav-link">Sistemas</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('presupuestos') || Auth::user()->hasRole('jefe_desarrollo') || Auth::user()->hasRole('asesor') || Auth::user()->hasRole('encargado_post_venta'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#cotizador" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="sidebarApps">
                                <i class="ri ri-currency-line"></i> <span>Cotizador</span>
                            </a>
                            <div class="collapse menu-dropdown" id="cotizador">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="cotizaciones" class="nav-link">Cotizaciones</a>
                                    </li>
                                    @if (!Auth::user()->hasRole('encargado_post_venta'))
                                    <li class="nav-item">
                                        <a href="solicitudes-cotizaciones" class="nav-link">Solicitudes Cotizaciones</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="materiales" class="nav-link">Materiales</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="sistemas" class="nav-link">Sistemas</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="acabados" class="nav-link">Acabados</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="precios-tipologias" class="nav-link">Precios</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="configuraciones" class="nav-link">Configuraciones</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="adicionales" class="nav-link">Adicionales</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="plantillas" class="nav-link">Plantillas</a>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </li>
                    @endif
                    @if (Auth::user()->hasRole('admin') ||
                            Auth::user()->hasRole('contratacion') ||
                            Auth::user()->hasRole('contabilidad') ||
                            Auth::user()->hasRole('asistentecomercial') ||
                            Auth::user()->hasRole('direccionCalidad') ||
                            Auth::user()->hasRole('direccionCalidadPruebaSodeker'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="terceros">
                                <i class="ri-group-line"></i> <span>Clientes</span>
                            </a>
                        </li>
                    @endif
                @endauth

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="home">
                        <i class="ri-price-tag-3-line"></i> <span>Productos</span>
                    </a>
                </li> --}}

                @auth
                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('compras'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#sidebarApps" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="sidebarApps">
                                <i class="ri-apps-2-line"></i> <span>Configuración</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarApps">
                                <ul class="nav nav-sm flex-column">
                                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('compras'))
                                        <li class="nav-item">
                                            <a href="accesorios" class="nav-link">Accesorios</a>
                                        </li>
                                    @endif

                                    @if (Auth::user()->hasRole('admin'))
                                        <li class="nav-item">
                                            <a href="basicos" class="nav-link">Básicos</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="lineas" class="nav-link">Líneas</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="vehiculos" class="nav-link">Vehículos</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="tipos-vehiculos" class="nav-link">Tipos Vehículos</a>
                                        </li>
                                    @endif

                                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('compras'))
                                        <li class="nav-item">
                                            <a href="perfiles" class="nav-link">Perfiles</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="vidrios-paneles" class="nav-link">Vidrios Paneles</a>
                                        </li>
                                    @endif
                                    {{-- <li class="nav-item">
                                        <a href="productosArketipos" class="nav-link">Productos Arketipo</a>
                                    </li> --}}
                                </ul>
                            </div>
                        </li>
                    @endif

                    @if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('asistentecomercial') || Auth::user()->hasRole('gestion_humana'))
                        <li class="nav-item">
                            <a class="nav-link menu-link" href="#usersApps" data-bs-toggle="collapse" role="button"
                                aria-expanded="false" aria-controls="usersApps">
                                <i class="ri-account-circle-line"></i> <span>Usuarios</span>
                            </a>
                            <div class="collapse menu-dropdown" id="usersApps">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="usuarios" class="nav-link">Usuarios</a>
                                    </li>
                                    @if (Auth::user()->hasRole('admin'))
                                        <li class="nav-item">
                                            <a href="roles" class="nav-link">Roles</a>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </li>
                    @endif
                @endauth

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarDashboards" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDashboards">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarDashboards">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="home" class="nav-link">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a href="dashboard-analytics" class="nav-link">@lang('translation.analytics')</a>
                            </li>
                            <li class="nav-item">
                                <a href="dashboard-crm" class="nav-link">@lang('translation.crm')</a>
                            </li>
                            <li class="nav-item">
                                <a href="index" class="nav-link">@lang('translation.ecommerce')</a>
                            </li>
                            <li class="nav-item">
                                <a href="dashboard-crypto" class="nav-link">@lang('translation.crypto')</a>
                            </li>
                            <li class="nav-item">
                                <a href="dashboard-projects" class="nav-link">@lang('translation.projects')</a>
                            </li>
                            <li class="nav-item">
                                <a href="dashboard-nft" class="nav-link"> @lang('translation.nft')</a>
                            </li>
                            <li class="nav-item">
                                <a href="dashboard-job" class="nav-link"><span>@lang('translation.job')</span> <span class="badge badge-pill bg-success">@lang('translation.new')</span></a>
                            </li>
                        </ul>
                    </div>
                </li> <!-- end Dashboard Menu -->

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarLayouts" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLayouts">
                        <i class="ri-layout-3-line"></i> <span>@lang('translation.layouts')</span><span class="badge badge-pill bg-danger">@lang('translation.hot')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarLayouts">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="layouts-horizontal" target="_blank" class="nav-link">@lang('translation.horizontal')</a>
                            </li>
                            <li class="nav-item">
                                <a href="layouts-detached" target="_blank" class="nav-link">@lang('translation.detached')</a>
                            </li>
                            <li class="nav-item">
                                <a href="layouts-two-column" target="_blank" class="nav-link">@lang('translation.two-column')</a>
                            </li>
                            <li class="nav-item">
                                <a href="layouts-vertical-hovered" target="_blank" class="nav-link">@lang('translation.hovered')</a>
                            </li>
                        </ul>
                    </div>
                </li>  --}}
                <!-- end Dashboard Menu -->

                {{-- <li class="menu-title"><i class="ri-more-fill"></i> <span>@lang('translation.pages')</span></li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarAuth" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAuth">
                        <i class="ri-account-circle-line"></i> <span>@lang('translation.authentication')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarAuth">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#sidebarSignIn" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarSignIn">@lang('translation.signin')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarSignIn">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-signin-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-signin-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarSignUp" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarSignUp">@lang('translation.signup')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarSignUp">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-signup-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-signup-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#sidebarResetPass" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarResetPass">@lang('translation.password-reset')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarResetPass">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-pass-reset-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-pass-reset-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#sidebarchangePass" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarchangePass">@lang('translation.password-create')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarchangePass">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-pass-change-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-pass-change-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#sidebarLockScreen" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLockScreen">@lang('translation.lock-screen')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarLockScreen">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-lockscreen-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-lockscreen-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#sidebarLogout" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLogout">@lang('translation.logout')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarLogout">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-logout-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-logout-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>

                            <li class="nav-item">
                                <a href="#sidebarSuccessMsg" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarSuccessMsg">@lang('translation.success-message')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarSuccessMsg">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-success-msg-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-success-msg-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarTwoStep" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarTwoStep">@lang('translation.two-step-verification')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarTwoStep">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-twostep-basic" class="nav-link">@lang('translation.basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-twostep-cover" class="nav-link">@lang('translation.cover')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarErrors" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarErrors">@lang('translation.errors')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarErrors">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="auth-404-basic" class="nav-link">@lang('translation.404-basic')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-404-cover" class="nav-link">@lang('translation.404-cover')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-404-alt" class="nav-link">@lang('translation.404-alt')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-500" class="nav-link">@lang('translation.500')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="auth-offline" class="nav-link">@lang('translation.offline-page')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarPages" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPages">
                        <i class="ri-pages-line"></i> <span>@lang('translation.pages')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarPages">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="pages-starter" class="nav-link">@lang('translation.starter')</a>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarProfile" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarProfile">@lang('translation.profile')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarProfile">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="pages-profile" class="nav-link">@lang('translation.simple-page')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="pages-profile-settings" class="nav-link">@lang('translation.settings')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="pages-team" class="nav-link">@lang('translation.team')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-timeline" class="nav-link">@lang('translation.timeline')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-faqs" class="nav-link">@lang('translation.faqs')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-pricing" class="nav-link">@lang('translation.pricing')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-gallery" class="nav-link">@lang('translation.gallery')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-maintenance" class="nav-link">@lang('translation.maintenance')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-coming-soon" class="nav-link">@lang('translation.coming-soon')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-sitemap" class="nav-link">@lang('translation.sitemap')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-search-results" class="nav-link">@lang('translation.search-results')</a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-privacy-policy" class="nav-link"><span>@lang('translation.privacy-policy')</span> <span class="badge badge-pill bg-success">@lang('translation.new')</span></a>
                            </li>
                            <li class="nav-item">
                                <a href="pages-term-conditions" class="nav-link"><span>Term & Conditions</span> <span class="badge badge-pill bg-success">@lang('translation.new')</span></a>
                            </li>
                        </ul>
                    </div>
                </li> --}}
                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarLanding" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-rocket-line"></i> <span>@lang('translation.landing')</span>

                    </a>
                    <div class="collapse menu-dropdown" id="sidebarLanding">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="landing" class="nav-link"> @lang('translation.one-page') </a>
                            </li>
                            <li class="nav-item">
                                <a href="nft-landing" class="nav-link"> @lang('translation.nft-landing') </a>
                            </li>
                            <li class="nav-item">
                                <a href="job-landing" class="nav-link"><span>@lang('translation.job')</span> <span class="badge badge-pill bg-success">@lang('translation.new')</span></a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                {{-- <li class="menu-title"><i class="ri-more-fill"></i> <span>@lang('translation.components')</span></li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarUI" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarUI">
                        <i class="ri-pencil-ruler-2-line"></i> <span>@lang('translation.base-ui')</span>
                    </a>
                    <div class="collapse menu-dropdown mega-dropdown-menu" id="sidebarUI">
                        <div class="row">
                            <div class="col-lg-4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="ui-alerts" class="nav-link">@lang('translation.alerts')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-badges" class="nav-link">@lang('translation.badges')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-buttons" class="nav-link">@lang('translation.buttons')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-colors" class="nav-link">@lang('translation.colors')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-cards" class="nav-link">@lang('translation.cards')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-carousel" class="nav-link">@lang('translation.carousel')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-dropdowns" class="nav-link">@lang('translation.dropdowns')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-grid" class="nav-link">@lang('translation.grid')</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-lg-4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="ui-images" class="nav-link">@lang('translation.images')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-tabs" class="nav-link">@lang('translation.tabs')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-accordions" class="nav-link">@lang('translation.accordion-collapse')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-modals" class="nav-link">@lang('translation.modals')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-offcanvas" class="nav-link">@lang('translation.offcanvas')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-placeholders" class="nav-link">@lang('translation.placeholders')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-progress" class="nav-link">@lang('translation.progress')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-notifications" class="nav-link">@lang('translation.notifications')</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-lg-4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a href="ui-media" class="nav-link">@lang('translation.media-object')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-embed-video" class="nav-link">@lang('translation.embed-video')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-typography" class="nav-link">@lang('translation.typography')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-lists" class="nav-link">@lang('translation.lists')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-general" class="nav-link">@lang('translation.general')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-ribbons" class="nav-link">@lang('translation.ribbons')</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="ui-utilities" class="nav-link">@lang('translation.utilities')</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarAdvanceUI" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAdvanceUI">
                        <i class="ri-stack-line"></i> <span>@lang('translation.advance-ui')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarAdvanceUI">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="advance-ui-sweetalerts" class="nav-link">@lang('translation.sweet-alerts')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-nestable" class="nav-link">@lang('translation.nestable-list')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-scrollbar" class="nav-link">@lang('translation.scrollbar')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-animation" class="nav-link">@lang('translation.animation')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-tour" class="nav-link">@lang('translation.tour')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-swiper" class="nav-link">@lang('translation.swiper-slider')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-ratings" class="nav-link">@lang('translation.ratings')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-highlight" class="nav-link">@lang('translation.highlight')</a>
                            </li>
                            <li class="nav-item">
                                <a href="advance-ui-scrollspy" class="nav-link">@lang('translation.scrollSpy')</a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="widgets">
                        <i class="ri-honour-line"></i> <span>@lang('translation.widgets')</span>
                    </a>
                </li> --}}
                {{--
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarForms" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarForms">
                        <i class="ri-file-list-3-line"></i> <span>@lang('translation.forms')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarForms">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="forms-elements" class="nav-link">@lang('translation.basic-elements')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-select" class="nav-link">@lang('translation.form-select')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-checkboxs-radios" class="nav-link">@lang('translation.checkboxs-radios')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-pickers" class="nav-link">@lang('translation.pickers')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-masks" class="nav-link">@lang('translation.input-masks')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-advanced" class="nav-link">@lang('translation.advanced')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-range-sliders" class="nav-link">@lang('translation.range-slider')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-validation" class="nav-link">@lang('translation.validation')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-wizard" class="nav-link">@lang('translation.wizard')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-editors" class="nav-link">@lang('translation.editors')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-file-uploads" class="nav-link">@lang('translation.file-uploads')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-layouts" class="nav-link">@lang('translation.form-layouts')</a>
                            </li>
                            <li class="nav-item">
                                <a href="forms-select2" class="nav-link">@lang('translation.select2') </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarTables" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarTables">
                        <i class="ri-layout-grid-line"></i> <span>@lang('translation.tables')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarTables">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="tables-basic" class="nav-link">@lang('translation.basic-tables')</a>
                            </li>
                            <li class="nav-item">
                                <a href="tables-gridjs" class="nav-link">@lang('translation.grid-js')</a>
                            </li>
                            <li class="nav-item">
                                <a href="tables-listjs" class="nav-link">@lang('translation.list-js')</a>
                            </li>
                            <li class="nav-item">
                                <a href="tables-datatables" class="nav-link">@lang('translation.datatables')</a>
                            </li>
                        </ul>
                    </div>
                </li> --}}
                {{--
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarCharts" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCharts">
                        <i class="ri-pie-chart-line"></i> <span>@lang('translation.charts')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarCharts">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#sidebarApexcharts" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarApexcharts">@lang('translation.apexcharts')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarApexcharts">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="charts-apex-line" class="nav-link">@lang('translation.line')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-area" class="nav-link">@lang('translation.area')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-column" class="nav-link">@lang('translation.column')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-bar" class="nav-link">@lang('translation.bar')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-mixed" class="nav-link">@lang('translation.mixed')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-timeline" class="nav-link">@lang('translation.timeline')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-candlestick" class="nav-link">@lang('translation.candlstick')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-boxplot" class="nav-link">@lang('translation.boxplot')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-bubble" class="nav-link">@lang('translation.bubble')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-scatter" class="nav-link">@lang('translation.scatter')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-heatmap" class="nav-link">@lang('translation.heatmap')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-treemap" class="nav-link">@lang('translation.treemap')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-pie" class="nav-link">@lang('translation.pie')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-radialbar" class="nav-link">@lang('translation.radialbar')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-radar" class="nav-link">@lang('translation.radar')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="charts-apex-polar" class="nav-link">@lang('translation.polar-area')</a>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <a href="charts-chartjs" class="nav-link">@lang('translation.chartjs')</a>
                            </li>
                            <li class="nav-item">
                                <a href="charts-echarts" class="nav-link">@lang('translation.echarts')</a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarIcons" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarIcons">
                        <i class="ri-compasses-2-line"></i> <span>@lang('translation.icons')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarIcons">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="icons-remix" class="nav-link">@lang('translation.remix')</a>
                            </li>
                            <li class="nav-item">
                                <a href="icons-boxicons" class="nav-link">@lang('translation.boxicons')</a>
                            </li>
                            <li class="nav-item">
                                <a href="icons-materialdesign" class="nav-link">@lang('translation.material-design')</a>
                            </li>
                            <li class="nav-item">
                                <a href="icons-lineawesome" class="nav-link">@lang('translation.line-awesome')</a>
                            </li>
                            <li class="nav-item">
                                <a href="icons-feather" class="nav-link">@lang('translation.feather')</a>
                            </li>
                            <li class="nav-item">
                                <a href="icons-crypto" class="nav-link"> <span>@lang('translation.crypto-svg')</span></a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                {{-- <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarMaps" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarMaps">
                        <i class="ri-map-pin-line"></i> <span>@lang('translation.maps')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarMaps">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="maps-google" class="nav-link">
                                    @lang('translation.google')
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="maps-vector" class="nav-link">
                                    @lang('translation.vector')
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="maps-leaflet" class="nav-link">
                                    @lang('translation.leaflet')
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}
                {{--
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#sidebarMultilevel" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarMultilevel">
                        <i class="ri-share-line"></i> <span>@lang('translation.multi-level')</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarMultilevel">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="#" class="nav-link">@lang('translation.level-1.1')</a>
                            </li>
                            <li class="nav-item">
                                <a href="#sidebarAccount" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAccount">@lang('translation.level-1.2')
                                </a>
                                <div class="collapse menu-dropdown" id="sidebarAccount">
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <a href="#" class="nav-link">@lang('translation.level-2.1')</a>
                                        </li>
                                        <li class="nav-item">
                                            <a href="#sidebarCrm" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarCrm">@lang('translation.level-2.2')
                                            </a>
                                            <div class="collapse menu-dropdown" id="sidebarCrm">
                                                <ul class="nav nav-sm flex-column">
                                                    <li class="nav-item">
                                                        <a href="#" class="nav-link">@lang('translation.level-3.1')</a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a href="#" class="nav-link">@lang('translation.level-3.2')</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li> --}}

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
    <div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
<div class="vertical-overlay"></div>
