Vue.component("comp-registro-liquidacion-ensamble", {
    inject: [
        "cambiarEstadoOrden", 
        "ListarBaseOrdenesProduccionDetallado"
    ],
    data: function () {
        return {
            inputDisabled: false,
            registro: {
                fecha: "",
                valor: "",
                observaciones: "" 
            }, 
            informacionObtenida: false,
            actualizar: 0,
        };
    },
    methods: {
        configurarFlatpickr(){
            $('.flatpickr' + this.orden.id).flatpickr(vue_global.configurarFlatpickr());
        },

        cambiarEstadoAcordeon(){
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.MostrarLiquidacionEnsamble();
                // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
                this.informacionObtenida = true;
            }
        },

        MostrarLiquidacionEnsamble(){
            const registro = {
                idOrdenProduccion: this.orden.id
            };
            vue_global.ajax_peticion("MostrarLiquidacionEnsamble", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.registro.fecha = respuesta.registroLiquidacion.fecha_liquidacion_ensamble;
                        this.registro.valor = this.FormatearNumeroConDecimales(respuesta.registroLiquidacion.valor_liquidacion_ensamble);
                        this.registro.observaciones = respuesta.registroLiquidacion.observaciones_liquidacion_ensamble;
                        this.orden.estado_liquidacion_ensamble = respuesta.registroLiquidacion.estado_liquidacion_ensamble;

                        this.$nextTick(() => {
                            if (this.registro.fecha != '0000-00-00') {
                                const fecha = flatpickr("#sel_fecha_liquidacion_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                                fecha.setDate(this.registro.fecha, true, "Y-m-d");
                            }
                        });
                    }
                }
            ]);
        },

        FormatearNumeroConDecimales(numero) {
            if (!numero) return '';
            // Convertimos el número a un string y verificamos si tiene decimales
            let partes = numero.toString().split('.');

            // Formateamos la parte entera con separadores de miles
            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            // Si tiene decimales, los convertimos en coma
            if (partes[1]) {
                partes[1] = partes[1].substring(0, 2); // Limitar a dos decimales
                return partes.join(','); // Unir con coma como separador decimal
            }

            return partes[0]; // Si no tiene decimales, solo devolvemos la parte entera
        },

        GuardarLiquidacionEnsamble(){
            this.calcularExpresion();
            let fecha = this.registro.fecha;
            let valor = this.registro.valor;
            let observaciones = this.registro.observaciones;
            let idOrdenProduccion = this.orden.id;
            if (fecha == "" || fecha == undefined || fecha == null || valor == null ||
                valor == "" || valor == undefined ||
                idOrdenProduccion == "" || idOrdenProduccion == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, ingrese todos los campos",
                });
                return false;
            }
            valor = String(valor)
            .replace(/\./g, '') // Elimina todos los puntos (separadores de miles)
            .replace(",", ".")  // Reemplaza la coma decimal por un punto
            .replace(/(?!^)-|[^0-9.-]/g, ''); // Permite números negativos correctamente

            this.registro.valor = this.FormatearNumeroConDecimales(valor);

            let registro = {
                fecha: fecha,
                valor: valor,
                observaciones: observaciones,
                idOrdenProduccion: idOrdenProduccion
            };
            vue_global.ajax_peticion("GuardarLiquidacionEnsamble", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.orden.estado_liquidacion_ensamble = respuesta.estado_liquidacion_ensamble;

                        if (this.orden.estado_liquidacion_ensamble == 2) {
                            this.inputDisabled = true;
                        }else {
                            this.inputDisabled = false;
                        }
                        this.actualizar = 0;
                    }else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.titulo,
                            text: respuesta.Respuesta,
                            timer: 1500
                        });

                        return false;
                    }
                }
            ]);
        },

        EditarLiquidacionEnsamble(){
            this.actualizar = 1;
            this.inputDisabled = false;
        },

        CancelarActualizacion(){
            this.actualizar = 0;
            this.MostrarLiquidacionEnsamble();
        },

        formatear_numeros(numero){
            return vue_global.formatear_numeros(numero);
        },

        formatearNumero(keyPath) {
            vue_global.formatearNumeroGlobal(this, keyPath);
        },
        formatearNumeros() {
            let numero = this.registro.valor;

            if (!numero) {
                console.warn('Valor vacío o undefined, se cancela el formateo.');
                return;
            }

            // Filtrar caracteres no permitidos (solo permitir números, operadores y decimales)
            let valorLimpio = String(numero).replace(/[^0-9+\-*/,.]/g, '');

            // Prevenir operadores repetidos consecutivos
            valorLimpio = valorLimpio.replace(/([+\-*/]){2,}/g, '$1'); // Reemplaza operadores duplicados con uno solo

            // Evitar que la expresión inicie con un operador (excepto '-')
            valorLimpio = valorLimpio.replace(/^[+\/*]/, '');

            // Divide la expresión en números y operadores sin perderlos
            let partes = valorLimpio.split(/([+\-*/])/g).filter(parte => parte.trim() !== '');

            // Formatea solo los números y reconstruye la expresión
            let expresionFormateada = partes.map(parte =>
                /^[0-9]/.test(parte) ? this.FormatoNumeros(parte) : parte
            ).join('');

            this.registro.valor = expresionFormateada;
        },
        FormatoNumeros(numero) {
            // Verificar si el valor es nulo, vacío o no es un número
            if (!numero) return '';

            // Convertir el valor a string y eliminar caracteres no numéricos excepto la coma y el punto
            numero = numero.toString().replace(/[^\d,\.]/g, '');

            // Separar la parte entera y la parte decimal (si existe)
            let [parteEntera, parteDecimal] = numero.split(',');

            // Eliminar cualquier punto extra antes de procesar
            if (parteEntera) {
                parteEntera = parteEntera.replace(/\./g, ''); // Eliminar todos los puntos de la parte entera
            }

            // Formatear la parte entera con punto como separador de miles
            if (parteEntera) {
                parteEntera = parteEntera.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            // Si no existe la parte decimal, pero el número tiene una coma (como indicativo de que falta la parte decimal), devolver la coma
            if (!parteDecimal && numero.includes(',')) {
                return `${parteEntera},`;
            }

            // Limitar la parte decimal a dos decimales si existe
            if (parteDecimal) {
                parteDecimal = parteDecimal.substring(0, 2);  // Limitar a dos decimales
            }
            let resultado = `${parteEntera}${parteDecimal ? ',' + parteDecimal : ''}`;
            return resultado;
        },
        calcularExpresion() {
            let expresion = this.registro.valor;
            if (!expresion) {
                console.warn('Expresión vacía o inválida, se cancela el cálculo.');
                return;
            }
            // 1. Eliminar los puntos usados como separadores de miles, pero no los decimales
            let expresionLimpia = expresion.replace(/\.(?=\d{3}(?:\D|$))/g, '');
            // 2. Reemplazar comas por puntos para manejar correctamente los decimales
            expresionLimpia = expresionLimpia.replace(/,/g, '.');
            // 3. Validar que la expresión solo contenga números, operadores y decimales, permitiendo números negativos
            if (!/^[-]?[\d]+([.]\d+)?([+\-*/][-]?[\d]+([.]\d+)?)*$/.test(expresionLimpia)) {
                console.error('Expresión contiene caracteres no permitidos.');
                return;
            }
            // 4. Verificar si la expresión termina en un operador y eliminarlo si es necesario
            expresionLimpia = expresionLimpia.replace(/[\+\-\*\/]$/, '');
            // 5. Si la expresión sigue siendo válida, evaluarla
            if (expresionLimpia.trim() == '') {
                console.error('Expresión inválida después de la limpieza.');
                return;
            }
            // 6. Evaluar la expresión matemática asegurando que los valores negativos se respeten
            let resultado = eval(expresionLimpia);

            // 7. Formatear el resultado
            let resultadoFormateado = this.FormatoNumeros(Math.abs(resultado).toString().replace('.', ','));

            // 8. Si el resultado original era negativo, volver a agregar el signo negativo
            if (resultado < 0) {
                resultadoFormateado = '-' + resultadoFormateado;
            }
            this.registro.valor = resultadoFormateado;
        },

    },
    computed: {
        deshabilitarInputs(){
            return this.orden.estado_liquidacion_ensamble == 2 && this.actualizar == 0 ? true : false;
        },
        obtenerEstado(){
            return this.orden.estado_liquidacion_ensamble == 2 ? 'alert-success alert-border-left' : 'alert-light alert-border-left';
        },
    },
    props: [
        "orden",
        "idUsuario"
    ],
    mounted() {
        this.$nextTick(() => {
            this.configurarFlatpickr();
        });
    },
    template: /* vue-html */`
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_liquidacion_ensamble' + orden.id">
        <div class="accordion-item shadow" :class="obtenerEstado">
            <h2 class="accordion-header" :id="'accordionwithicon_liquidacion_ensamble'+ orden.id">
                <button :id="'btn_liquidacion_ensamble' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_liquidacion_ensamble'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_liquidacion_ensamble'+ orden.id"  @click="cambiarEstadoAcordeon()">
                    <i class="ri-money-dollar-circle-line fs-16"></i>&nbsp;Liquidación ensamble
                </button>
            </h2>
            <div :id="'accor_icon_liquidacion_ensamble'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_liquidacion_ensamble'+ orden.id" :data-bs-parent="'#accordionWithicon_liquidacion_ensamble'+ orden.id">
                <div class=" px-0 pt-0 accordion-body">
                    <div class="m-2">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_liquidacion_ensamble'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha" required="" v-model="registro.fecha">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Valor</label>
                                <!--<input type="text" :id="'txt_valor_liquidacion_ensamble'+ orden.id" class="form-control" placeholder="$" required="" v-model="registro.valor" @input="formatearNumero('registro.valor')" :disabled="deshabilitarInputs">-->
                                <input type="text" :id="'txt_valor_liquidacion' + orden.id" class="form-control mt-2" placeholder="$" required v-model="registro.valor" @input="formatearNumeros" @keyup.enter="calcularExpresion" :disabled="deshabilitarInputs">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Observaciones</label>
                                <textarea class="form-control" :id="'txt_observaciones_liquidacion_ensamble'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="deshabilitarInputs"></textarea>
                            </div>
                        </div>
                    </div>
                    <div>
                </div>
                <div style="text-align: right;" class="me-2">
                <button class="btn btn-sm btn-soft-danger" v-show="orden.estado_liquidacion_ensamble == 2 && actualizar == 1" @click="CancelarActualizacion()">Cancelar</button>
                <button class="btn btn-sm btn-success" v-show="orden.estado_liquidacion_ensamble == 2 && actualizar == 1" @click="GuardarLiquidacionEnsamble()">Actualizar</button>
                <button class="btn btn-sm btn-soft-primary" v-show="orden.estado_liquidacion_ensamble == 2 && actualizar != 1" @click="EditarLiquidacionEnsamble()">Editar</button>
                <button class="btn btn-sm btn-success" @click="GuardarLiquidacionEnsamble()" v-show="orden.estado_liquidacion_ensamble != 2">Guardar</button>
                </div>
            </div>
        </div>
        </div>
    </div>
`,
}

);
