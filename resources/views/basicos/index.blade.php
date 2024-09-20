@extends('layouts.velzon.master')
@section('title', 'Basicos')
@section('content_header')
    Listado Básicos
@stop
@section('content')
<div id="app">
    <div id="pagina_principal">

        <div class="container-fluid">

            <div class="position-relative mx-n4 mt-n4">
                <div class="profile-wid-bg profile-setting-img">
                    <img :src='formulario.logo' class="profile-wid-img" alt="">
                    <div class="overlay-content">
                        <div class="text-end p-3">
                            <div class="p-0 ms-auto rounded-circle profile-photo-edit">
                                <input id="profile-foreground-img-file-input" type="file" class="profile-foreground-img-file-input">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xxl-3">
                    <div class="card mt-n5">
                        <div class="card-body p-4">
                            <div class="text-center">
                                <div class="profile-user position-relative d-inline-block mx-auto  mb-4">
                                    <img :src='formulario.logo' class="rounded-circle avatar-xl img-thumbnail user-profile-image" alt="user-profile-image">
                                    <div class="avatar-xs p-0 rounded-circle profile-photo-edit">
                                        {{-- <input id="profile-img-file-input" type="file" class="profile-img-file-input"> --}}
                                        <label for="profile-img-file-input" class="profile-photo-edit avatar-xs">
                                            <span class="avatar-title rounded-circle bg-light text-body">
                                                <i class="ri-camera-fill"></i>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                                <h5 class="fs-16 mb-1" v-text='formulario.nombre'></h5>
                                <p class="text-muted mb-0">Empresa / @{{formulario.nombre}}</p>
                            </div>
                        </div>
                    </div>
                    <!--end card-->
                </div>
      
                <!--end col-->
                <div class="col-xxl-9">
                    <div class="card mt-xxl-n5">
                        <div class="card-header">
                            <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#personalDetails" role="tab" aria-selected="true">
                                        <i class="fas fa-home"></i> Datos Básicos
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#changePassword" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="far fa-user"></i> Portafolio
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" data-bs-toggle="tab" href="#experience" role="tab" aria-selected="false" tabindex="-1">
                                        <i class="far fa-envelope"></i> Envío Correos
                                    </a>
                                </li>
                            </ul>
                        </div>
    
                        <div class="card-body p-4">
                            <div class="tab-content">
                                <div class="tab-pane active show" id="personalDetails" role="tabpanel">
                                    <form action="javascript:void(0);">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="mb-3">
                                                    <label for="firstnameInput" class="form-label">Nombre</label>
                                                    <input type="text" class="form-control" id="firstnameInput" placeholder="Enter your firstname" :value='formulario.nombre'>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="phonenumberInput" class="form-label">Phone Number</label>
                                                    <input type="text" class="form-control" id="phonenumberInput" placeholder="Enter your phone number" :value='formulario.telefono1'>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="emailInput" class="form-label">Email Address</label>
                                                    <input type="email" class="form-control" id="emailInput" placeholder="Enter your email" value="daveadame@velzon.com">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="zipcodeInput" class="form-label">Dirección</label>
                                                <input type="text" class="form-control" minlength="5" maxlength="6" id="zipcodeInput" placeholder="Enter zipcode" :value="formulario.direccion">
                                            </div>
                                        </div>
                                        <!--end col-->
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="cityInput" class="form-label">Ciudad</label>
                                                    <input type="text" class="form-control" id="cityInput" placeholder="City" value="California">
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="mb-3 pb-2">
                                                    <label for="exampleFormControlTextarea" class="form-label">Descripción</label>
                                                    <textarea class="form-control" id="exampleFormControlTextarea" placeholder="Enter your description" rows="3">Hi I'm Anna Adame,It will be as simple as Occidental; in fact, it will be Occidental. To an English person, it will seem like simplified English, as a skeptical Cambridge friend of mine told me what Occidental is European languages are members of the same family.</textarea>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-lg-12">
                                                <div class="hstack gap-2 justify-content-end">
                                                    <button type="submit" class="btn btn-success"  @click="Mostrar(formulario.id,'editar')" >Actualizar</button>
                                                    {{-- <button type="button" class="btn btn-soft-success">Cancel</button> --}}
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
                                        <!--end row-->
                                    </form>
                                </div>
                                <!--end tab-pane-->
    
                                <div class="tab-pane" id="changePassword" role="tabpanel">
                                    <div class="card-body">
                                        <div class="mb-3 d-flex">
                                            <div class="avatar-xs d-block flex-shrink-0 me-3">
                                                <span class="avatar-title rounded-circle fs-16 bg-dark">
                                                    <i class="ri-global-fill"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" id="websiteInput" placeholder="www.example.com" value="www.velzon.com">
                                        </div>
                                        <div class="mb-3 d-flex">
                                            <div class="avatar-xs d-block flex-shrink-0 me-3">
                                                <span class="avatar-title rounded-circle fs-16 bg-primary text-light">
                                                    <i class="ri-facebook-fill"></i>
                                                </span>
                                            </div>
                                            <input type="email" class="form-control" id="gitUsername" placeholder="Username" value="@daveadame">
                                        </div>
                                        <div class="mb-3 d-flex">
                                            <div class="avatar-xs d-block flex-shrink-0 me-3">
                                                <span class="avatar-title rounded-circle fs-16 bg-info">
                                                    <i class="ri-twitter-fill"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" id="dribbleName" placeholder="Username" value="@dave_adame">
                                        </div>
                                        <div class="d-flex">
                                            <div class="avatar-xs d-block flex-shrink-0 me-3">
                                                <span class="avatar-title rounded-circle fs-16 bg-danger">
                                                    <i class="ri-instagram-fill"></i>
                                                </span>
                                            </div>
                                            <input type="text" class="form-control" id="pinterestName" placeholder="Username" value="Advance Dave">
                                        </div>
                                    </div>
                                </div>
                                <!--end tab-pane-->
    
                                <div class="tab-pane show" id="experience" role="tabpanel">
                                    <h6 class="fs-14 mb-1">Configuración SMTP</h6>
                                    <p class="text-muted">Agrega la configuración SMTP de tu correo para el envío de correos corporativos.</p>
    
                                    <form action="javascript:void(0);">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="phonenumberInput" class="form-label">SMTP</label>
                                                <input type="text" class="form-control" id="phonenumberInput" placeholder="Enter your phone number" value="+(1) 987 6543">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="emailInput" class="form-label">Puerto</label>
                                                <input type="email" class="form-control" id="emailInput" placeholder="Enter your email" value="daveadame@velzon.com">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                            <label for="emailInput" class="form-label">Correo</label>
                                            <input type="email" class="form-control" id="emailInput" placeholder="Enter your email" value="daveadame@velzon.com">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="zipcodeInput" class="form-label">Contraseña</label>
                                                <input type="password" class="form-control" minlength="5" maxlength="6" id="zipcodeInput" placeholder="Enter zipcode" value="90011">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label for="cityInput" class="form-label">Confirmar Contraseña</label>
                                                <input type="password" class="form-control" id="cityInput" placeholder="City" value="California">
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-lg-12">
                                            <div class="hstack gap-2 justify-content-end">
                                                <button type="submit" class="btn btn-primary">Updates</button>
                                                <button type="button" class="btn btn-soft-success">Cancel</button>
                                            </div>
                                        </div>
                                        <!--end col-->
                                    </div>
                                    <!--end row-->
                                </form>
                                </div>
                                <!--end tab-pane-->
    
                            </div>
                        </div>
                    </div>
                </div>
<!--end col-->
            </div>
<!--end row-->

        </div>

        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Basico</h5>
                    <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" @click="CerrarModal()"></button>
                </div>
                <div class="modal-body">

                <div class="row">
                    <div class="col-xs-6 col-sm-6	col-md-6 col-lg-6">
                        <div class="form-group">
                        <div class="mb-3">
                                <label class="form-label" for="">Nombre</label>
                            <input type="text" v-model="registro.nombre" class="form-control accion">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="mb-3">
                        <label class="form-label" for="">Dirección</label>
                        <input type="text" v-model="registro.direccion" class="form-control accion">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="mb-3">
                        <label class="form-label" for="">Red Social 1</label>
                        <input type="text" v-model="registro.redSocial1" class="form-control accion">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="mb-3">
                        <label class="form-label" for="">Teléfono Celular</label>
                        <input type="text" v-model="registro.telefono2" class="form-control accion">
                        </div>
                    </div>
                    </div>
                    <div class="col-xs-6 col-sm-6	col-md-6 col-lg-6">
                        <div class="form-group">
                        <div class="mb-3">
                            <label class="form-label" for="">Red Social 2</label>
                            <input type="text" v-model="registro.redSocial2" class="form-control accion">
                        </div>
                        </div>
                        <div class="form-group">
                        <div class="mb-3">
                            <label class="form-label" for="">Red Social 3</label>
                            <input type="text" v-model="registro.redSocial3" class="form-control accion">
                        </div>
                        </div>
                        <div class="form-group">
                        <div class="mb-3">
                            <label class="form-label" for="">Teléfono fijo</label>
                            <input type="text" v-model="registro.telefono1" class="form-control accion">
                        </div>
                        </div>
                    
                    </div>
                </div>
                <div class="form-group row">
                    <input type="file" id="file_imagen" name="file_imagen"
                    class="dropify" data-default-file />
                </div>
                </div>
                <div class="modal-footer">
                <button type="button" class="btn btn-success "  @click="Crear()" v-if="botonMostrar=='Nuevo'">Guardar</button>
                <button id="btn_actualizar" type="button" class="btn btn-success " @click="Actualizar()" v-else>Actualizar</button>
                <button type="button" class="btn btn-secondary " data-bs-dismiss="modal" @click="CerrarModal()">Cerrar</button>
                </div>
                </div>
            </div>
        </div>
    </div>
        <!-- fin modal -->
</div>
@stop
@section('css')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" integrity="sha512-cyzxRvewl+FOKTtpBzYjW6x6IAYUCZy3sGP40hn+DQkqeluGRCax7qztK2ImL64SA+C7kVWdLI6wvdlStawhyw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/css/dropify.min.css" integrity="sha512-EZSUkJWTjzDlspOoPSpUFR0o0Xy7jdzW//6qhUkoZ9c4StFkVsp9fbbd0O06p9ELS3H486m4wmrCELjza4JEog==" crossorigin="anonymous" referrerpolicy="no-referrer" />

@stop
@section('js')

<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
{{-- librerias externas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>

{{-- <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js" integrity="sha512-6lplKUSl86rUVprDIjiW8DuOniNX8UDoRATqZSds/7t6zCQZfaCe3e5zcGaQwxa8Kpn5RTM9Fvl3X2lLV4grPQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Dropify/0.2.2/js/dropify.min.js" integrity="sha512-8QFTrG0oeOiyWo/VM9Y8kgxdlCryqhIxVeRpWSezdRRAvarxVtwLnGroJgnVW9/XBRduxO/z1GblzPrMQoeuew==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
{{-- librias internas --}}
<script src="js/global.js"></script> 
<script src="js/basicos/basicos.js"></script> 

<script>
    // function getRoundedCanvas(sourceCanvas) {
    //   var canvas = document.createElement('canvas');
    //   var context = canvas.getContext('2d');
    //   var width = sourceCanvas.width;
    //   var height = sourceCanvas.height;
    //   canvas.width = width;
    //   canvas.height = height;
    //   context.imageSmoothingEnabled = true;
    //   context.drawImage(sourceCanvas, 0, 0, width, height);
    //   context.globalCompositeOperation = 'destination-in';
    //   context.beginPath();
    //   context.arc(width / 2, height / 2, Math.min(width, height) / 2, 0, 2 * Math.PI, true);
    //   context.fill();
    //   return canvas;
    // }
</script>
@stop