Vue.component("comp-mostrar-cotizacion", {
  name: "comp-mostrar-cotizacion",
  provide() {
    return {
      CalcularTotalesCotizacionPost: this.CalcularTotalesCotizacionPost,
    };
  },
  data: function () {
    return {
      tipoExportable: "general",
      idVersionSeleccionada: null,
      isVersionActual: true,
      formatoPDF: {
        encabezadoCotizacion: [],
        itemsCotizacion: [],
        adicionales:[],
        costos_totales:[],
        parametros:[],
        acabadoAluminio: "",
      },
      informacionGeneral: {
        cliente: "",
        proyecto: "",
        ciudad: "",
        direccion: "",
        clasificacionCotizacion: "",
        clasificacionObra: "",
        ivaAplicado: "",
        valorEstimado: "",
        codigo: "",
        colorAluminio: "",
        notas: "",
        fechaCreacion: "",
        estado: "",
        isBeneficioTributario: "",
        participantes: [],
      },

      resumenCostos: [],
      mostrarCostosItem: {
        referenciaItem: "",
        idItemCotizacionMostrarCostos: null,
        mostrarCostos: false,
        infoItem:{},
      },
      totalesCostos: {
        cantidad: 0,
        area_total: 0,
        ventaneria: 0,
        perfiles: 0,
        accesorios: 0,
        vidrios: 0,
        materiales: 0,
        mano_obra_ensamble: 0,
        mano_obra_instalacion: 0,
        incrementos: 0,
        costo_m2: 0,
        costo_unitario: 0,
        costo_total: 0,
        porcentaje_equivalente: 0,
        valor_unit: 0,
        valor_m2: 0,
        valor_total: 0,
      },

      tipoCostos: "unitario", // unitario, total se usa para mostrar los costos totales en el modal de costos
      tipoVisualizadorCostos: "unitario", // unitario, detalle venta

      tipoModalParticipantes: "ver", // ver, nuevo
      participantesParaSeleccion: [],
    };
  },
  methods: {
    initializeTabs() {
      // Reinicializar tabs de Bootstrap para evitar conflictos
      try {
        const tabElements = document.querySelectorAll('[data-bs-toggle="tab"]');
        tabElements.forEach(tabEl => {
          // Limpiar event listeners previos
          const existingTab = bootstrap.Tab.getOrCreateInstance(tabEl);
          if (existingTab) {
            existingTab.dispose();
          }
          // Crear nueva instancia
          new bootstrap.Tab(tabEl);
        });
      } catch (error) {
        console.warn('Error inicializando tabs:', error);
      }
    },

    // Obtener las iniciales del nombre de usuario
    obtenerIniciales(nombreUsuario) {
      if (!nombreUsuario) return 'NN';
      
      const nombres = nombreUsuario.trim().split(' ');
      if (nombres.length === 1) {
        return nombres[0].substring(0, 2).toUpperCase();
      } else {
        return (nombres[0].charAt(0) + nombres[1].charAt(0)).toUpperCase();
      }
    },

    // Asignar color basado en el ID del participante para consistencia
    obtenerColorParticipante(idParticipante) {
      const colores = ['success', 'info', 'primary', 'warning'];
      // Usar el ID del participante para generar un índice consistente
      const indice = idParticipante % colores.length;
      return colores[indice];
    },

    // Inicializar tooltips para los participantes
    inicializarTooltipsParticipantes() {
      this.$nextTick(() => {
        // Destruir tooltips existentes para evitar duplicados
        const existingTooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        existingTooltips.forEach(element => {
          const tooltip = bootstrap.Tooltip.getInstance(element);
          if (tooltip) {
            tooltip.dispose();
          }
        });

        // Inicializar nuevos tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
          return new bootstrap.Tooltip(tooltipTriggerEl);
        });
      });
    },

    EditarCotizacion() {
      vue_cotizaciones.tipoVista = "editar";
      vue_cotizaciones.idCotizacion = this.idCotizacion;
    },

    Volver() {
      vue_cotizaciones.tipoVista = "lista";
      vue_cotizaciones.idCotizacion = null;
    },

    MostrarCotizacion(idVersion) {
      
      this.idVersionSeleccionada = idVersion;  
      
      const registro = {
        idCotizacion: this.idCotizacion,
        idVersion: idVersion
      };

      vue_global.ajax_peticion("MostrarCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == "success") {
            this.informacionGeneral.cliente = respuesta.cotizacion.cliente;
            this.informacionGeneral.proyecto = respuesta.cotizacion.obra;
            this.informacionGeneral.ciudad = respuesta.cotizacion.ciudad;
            this.informacionGeneral.direccion = respuesta.cotizacion.direccion;
            this.informacionGeneral.clasificacionCotizacion = respuesta.cotizacion.clasificacion_cotizacion;
            this.informacionGeneral.clasificacionObra = respuesta.cotizacion.clasificacion_obra;
            this.informacionGeneral.ivaAplicado = respuesta.cotizacion.iva_aplicado;
            this.informacionGeneral.valorEstimado = respuesta.cotizacion.valor_estimado;
            this.informacionGeneral.codigo = respuesta.cotizacion.codigo;
            this.informacionGeneral.fechaCreacion = respuesta.cotizacion.fecha_creacion;
            this.informacionGeneral.notas = respuesta.cotizacion.notas;
            this.informacionGeneral.colorAluminio = respuesta.cotizacion.color_aluminio;
            this.informacionGeneral.estado = respuesta.cotizacion.estado;
            this.informacionGeneral.participantes = respuesta.participantes;
            this.informacionGeneral.isBeneficioTributario = respuesta.cotizacion.is_beneficio_tributario;

            // Inicializar tooltips para los participantes
            this.inicializarTooltipsParticipantes();

            // Reiniciar los componentes de items y totales
            if (this.$refs.cotizacionItems && typeof this.$refs.cotizacionItems.MostrarItemsCotizacion === "function") {
              this.$refs.cotizacionItems.MostrarItemsCotizacion();
            }
            if (this.$refs.cotizacionTotales && typeof this.$refs.cotizacionTotales.ObtenerViaticosCotizacion === "function") {
              this.$refs.cotizacionTotales.ObtenerViaticosCotizacion();
            } 
            if (this.$refs.cotizacionTotales && typeof this.$refs.cotizacionTotales.ObtenerConfiguracionCotizacion === "function") {
              this.$refs.cotizacionTotales.ObtenerConfiguracionCotizacion();
            } 
            if (this.$refs.cotizacionTotales && typeof this.$refs.cotizacionTotales.ObtenerTotalesCotizacion === "function") {
              this.$refs.cotizacionTotales.ObtenerTotalesCotizacion();
            } 
            if (this.$refs.cotizacionTotales && typeof this.$refs.cotizacionTotales.MostrarAdicionalesCotizacion === "function") {
              this.$refs.cotizacionTotales.MostrarAdicionalesCotizacion();
            } 
          }
        },
      ]);
    },

    CalcularItems() {
      this.$refs.cotizacionItems.CalcularTotalesItems();
    },

    CalcularTotalesCotizacionPost() {
      // Coalesce: cuando esto se dispara una vez por ítem (bucle de N ítems en
      // CalcularTotalesItems), colapsa la ráfaga en un único recálculo de
      // totales al final. Antes generaba N recálculos completos de la cotización
      // (cada uno O(N)), lo que producía miles de consultas por carga.
      if (this._calcTotalesTimer) clearTimeout(this._calcTotalesTimer);
      this._calcTotalesTimer = setTimeout(() => {
        this._calcTotalesTimer = null;
        this.$refs.cotizacionTotales.Calcular();
      }, 500);
    },

    ExportarExcelCotizacion(tipoExportable) {
      this.tipoExportable = tipoExportable;

      if (this.informacionGeneral.estado != 3) { // Solo se puede exportar si la cotización está aprobada
        return;
      }

      const url = `${window.location.origin}/GenerarExcelCotizacion/${this.idCotizacion}/${this.idVersionSeleccionada}/${this.tipoExportable}`;
      console.log('URL', url, 'id', this.idCotizacion, 'version', this.idVersionSeleccionada);
      window.open(url, '_blank'); 
    },

    ExportarExcelCotizacionClientes() {
      const url = `${window.location.origin}/GenerarExcelCotizacionClientes/${this.idCotizacion}`;
      console.log('URL', url, 'id', this.idCotizacion);
      // Quita el "download" y abre la URL para ver el dd()
      window.open(url, '_blank'); // o location.href = url;
    },

    ExportarPDFCotizacion(tipoExportable) {
      this.tipoExportable = tipoExportable;
      
      let registro ={
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersionSeleccionada,
        tipoExportable: this.tipoExportable
      }

      new Promise((resolve) => {
        vue_global.ajax_peticion(
          "GenerarPDFCotizacion",
          registro,
          [
            (respuesta) => {
              if (respuesta.status === "success") {
                this.formatoPDF.encabezadoCotizacion = respuesta.encabezadoCotizacion;
                this.formatoPDF.itemsCotizacion = respuesta.itemsCotizacion;
                this.formatoPDF.adicionales = respuesta.adicionales;
                this.formatoPDF.costos_totales = respuesta.costos_totales;
                this.formatoPDF.parametros = respuesta.parametros;
                this.formatoPDF.acabadoAluminio = respuesta.acabado_aluminio;
              }
              resolve();
            },
          ]
        );
      }).then(() => {
        window.scrollTo(0, 0);

        setTimeout(() => {
          const encabezado = this.formatoPDF.encabezadoCotizacion;
          let encabezado_codigo = encabezado.codigo_cotizacion || 0;
          const items = this.formatoPDF.itemsCotizacion || [];
          console.log(items);
          
          const adicionales = this.formatoPDF.adicionales || [];
          const costos_totales = this.formatoPDF.costos_totales || [];
          let valor_total = this.formatoPDF.costos_totales.valor_total
          const parametros = this.formatoPDF.parametros || [];
          const acabadoAluminio = this.formatoPDF.acabadoAluminio || "N/A";
          let altoItem = 0; 
          let id_tipo_iva = parametros.id_tipo_iva;
          let totalGlobal = parseFloat(valor_total) + adicionales.reduce((acc, item) => acc + parseFloat(item.total_adicional), 0);
          let largoHoja = 270;

          const fechaFormateada = new Date().toISOString().split("T")[0];
          const fileName = `COT_${encabezado_codigo}_${fechaFormateada}.pdf`;

          const bloqueAdicionales = adicionales.length > 0
            ? `
              <div style="width: 95%; margin-top:10px;">
                <div style="width: 100%; padding-left:10px; padding-right:10px; border: 1px solid black; text-align: start;">

                  <!-- Encabezado -->
                  <div style="padding:5px; display: flex; border-bottom: 1px solid black; font-weight: bold;">
                    <span style="flex: 1; font-size: 11px;">Adicionales</span>
                    <span style="flex: 0.5; font-size: 11px; text-align:right;">Precio</span>
                    <span style="flex: 0.5; font-size: 11px; text-align:right;">Total adicional</span>
                  </div>

                  <!-- Filas -->
                  ${adicionales.map(adic => `
                  <div style="padding:5px; display: flex; border-bottom: 1px dashed #e0e0e0;">
                    <span style="flex: 1; font-size: 10px;">${adic.descripcion || ""}</span>
                    <span style="flex: 0.5; font-size: 10px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                      }).format(adic.precio || 0)}
                    </span>
                    <span style="flex: 0.5; font-size: 10px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                      }).format(adic.total_adicional || 0)}
                    </span>
                  </div>
                  `).join("")}
                </div>
              </div>
            `: "";

          const crearItemHTML = (item, index) => `
          <div>
            <div style="width: 95%; display: flex; margin-top:20px; background-color: #e0e0e0ff;">
              <div style="text-align: left; padding-left:10px; width: 10%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Item: ${index + 1} </strong></p>
                </div>
              </div>
              <div style="text-align: left; padding-left:10px; width: 30%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Tipo: </strong>${item.tipo}</p>
                </div>
              </div>
              <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Serie:</strong> ${item.serie}</p>
                </div>
              </div>
              <div style="text-align: start; width: 40%; padding-left:10px; border: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Ubicación: </strong>${item.ubicacion}</p>
                </div>
              </div>
            </div>
            <div style="width: 95%; display: flex;">
              <div style="text-align: left; padding-left:10px; width: 50%; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Largo: </strong> ${item.largo}</p>
                </div>
              </div>
              <div style="text-align: left; padding-left:10px; width: 50%; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Alto: </strong>${item.alto}</p>
                </div>
              </div>
              <div style="text-align: left; padding-left:10px; width: 50%; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px;">
                    <strong>Precio Unit: </strong>
                      ${ new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(item.precio_unitario || 0) }
                  </p>
                </div>
              </div>
              <div style="text-align: left; padding-left:10px; width: 50%; border-left: 1px solid black; border-right: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "></p>
                </div>
              </div>
            </div>
            <div style="width: 95%; display: flex;">
              <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Cantidad: </strong>${item.cantidad}</p>
                </div>
              </div>
              <div style="text-align: start; width: 50%; padding-left:10px; border-bottom: 1px solid black; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Area: </strong>${item.area.toFixed(2).replace(".", ",")}
                </div>
              </div>
              <div style="text-align: start; width: 50%; padding-left:10px; border-bottom: 1px solid black; border-left: 1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px;">
                    <strong>Precio Total: </strong>
                      ${ new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(item.precio_total || 0) }
                  </p>
                </div>
              </div>
              <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black; border-top:0px">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px;">
                    <strong>Precio $/m2:  </strong>
                      ${ new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(item.precio_mt2 || 0) }
                  </p>
                </div>
              </div>
            </div>
            <div style="width: 95%; display: flex;">
              <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px dashed  black; border-left: 1px solid black; border-right:1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px; "><strong>Vidrio: </strong> ${item.vidrio}</p>
                </div>
              </div>
            </div>
            <div style="width: 95%; display: flex;">
              <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px solid black; border-left: 1px solid black; border-right:1px solid black;">
                <div style="padding:4px;">
                  <p style="margin: 0; font-size: 8px;">
                    ${ item.nota 
                      ? item.nota
                      .replace(/<\/p>\s*<p>/gi, "\n")
                      .replace(/<\/?[^>]+(>|$)/g, "")
                      .split("\n")
                      .map((linea, i) => i === 0 ? linea.trim() : `* ${linea.trim()}`)
                      .join("<br>")
                      : "Sin observación" 
                    }
                  </p>
                </div>
              </div>
            </div>
          </div>
          `;

          const bloquesPaginas = [];

          let htmlPagina1 = `
            <div class="pagina">
              <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; margin-bottom:10px; align-items: center; border-bottom: 1px solid black;">
                <div style="text-align: left;">
                  <p style="margin: 0;">Cotización: ${encabezado_codigo}</p>
                </div>
                <div style="text-align: center; margin-left:80px; flex-grow: 1;">
                  <p style="margin: 0;">Página: 1</p>
                </div>
                <div style="text-align: right;">
                  <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                </div>
              </div>

              <div style="width: 95%; padding-left:20px; padding-right:20px; padding-bottom: 5px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px; ">
                  <img src="http://localhost:8000/build/images/ventanar_logo_2.png" alt="Logo" style="width: 140px; height: auto;">
                </div>
                <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                  <p style="margin: 0; font-size: 12px"><strong>PROPUESTA DE PRESUPUESTO</strong></p>
                  <p style="margin: 0; font-size: 12px;">N° Cotización: ${encabezado_codigo}</p>
                </div>
                <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                  <p style="margin: 0; font-size: 9px;"><strong>CÓDIGO: </strong> ${encabezado_codigo}</p>
                  <p style="margin: 0; font-size: 9px;"><strong>FECHA: </strong>${encabezado.fecha_creacion}</p>
                </div>
              </div>

              <div style="width: 100%; display: flex; margin: 0; padding: 0;">
                <div style="width: 95%; font-size: 9px; text-align: center; border: 1px solid black; padding: 4px; box-sizing: border-box;">
                  <p style="margin: 0; font-weight: bold;">VENTANAR S.A.S.</p>
                  <p style="margin: 2px 0;">PLANTA DE PRODUCCIÓN PRINCIPAL - GIRON - Cra 17 No 59-51 Int. 2 PBX (7) 6898007</p>
                  <p style="margin: 2px 0;">OFICINAS DE BOGOTÁ - Av Cra 68 # 75ª-50, Torre Ofiespacios del CC Metropolis, Oficina 427</p>
                </div>
              </div>

              <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; border-bottom:0px">
                <div style="text-align: center;  width: 95%;">
                  <p style="margin: 0; font-size: 10px; padding:5px;"><strong>COTIZACIÓN PROYECTO: ${encabezado.nombre_obra}</strong></p>
                </div>
              </div>

              <div style="width: 95%; display: flex;">
                <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                  <div style="padding:5px;">
                    <p style="margin: 0; font-size: 9px; "><strong>Cliente: </strong>${encabezado.nombre_cliente}</p>
                  </div>
                </div>
                <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                  <div style="padding:5px;">
                    <p style="margin: 0; font-size: 9px; "><strong>Email: </strong>${encabezado.email_cliente}</p>
                  </div>
                </div>
                <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                  <div style="padding:5px;">
                    <p style="margin: 0; font-size: 9px; "><strong>Teléfono: </strong>${encabezado.telefono_cliente}</p>
                  </div>
                </div>
              </div>
              <div style="width: 95%; display: flex;">
                <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                  <div style="padding:5px;">
                    <p style="margin: 0; font-size: 9px; "><strong>Dirección: </strong>${encabezado.direccion_obra}</p>
                  </div>
                </div>
                <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black; border-top:0px">
                  <div style="padding:5px;">
                    <p style="margin: 0; font-size: 9px; "><strong>Ciudad: </strong>${(encabezado.ciudad_obra || "").split(",")[0]}</p>
                  </div>
                </div>
              </div>

              <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                <div style="text-align: center;  width: 95%;">
                  <p style="margin: 0; font-size: 9px; padding:5px; font-weight:bold;">CONSOLIDADO DE CARPINTERÍA EN ALUMINIO CON ACABADO: ${acabadoAluminio}</p>
                </div>
              </div>
              <hr style="width: 95%; margin-left:0px">
            </div>
          `;

          const bloqueResumenTotales = `
            <div style="width: 95%; display: flex; margin-top:10px;">
              <div style="text-align: left; padding-left:10px; width: 50%;">
                <div style="padding:5px;">
                  <p style="margin: 0; font-size: 10px; "><strong>Nota: Los precios unitarios NO INCLUYEN AIU ni IVA</strong></p>
                </div>
                <div style="padding:5px;">
                  <p style="margin: 0; font-size: 10px; "><strong>Total Áreas: </strong> ${encabezado.area_total.toFixed(2).replace(".", ",")}</p>
                </div>
              </div>

              ${((this.tipoExportable =='general' && id_tipo_iva == 1) || (this.tipoExportable =='general' && id_tipo_iva == 3)) ? `
                <div style="text-align:start; width:50%; padding:10px; border:1px solid black;">
                  <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                    <span style="flex:0.5; font-size:9px;"><strong>Costo Directo:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.costo_directo || 0) }
                    </span>
                  </div>

                  ${ (costos_totales.valor_descuento != "0.00" || costos_totales.porcentaje_descuento != "0.00") ? `
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Descuento:</strong></span>
                      <span style="flex:0.3; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                        }).format(costos_totales.porcentaje_descuento || 0) }%
                      </span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.valor_descuento || 0) }
                      </span>
                    </div>
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Subtotal:</strong></span>
                      <span style="flex:0.3;"></span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.sub_total_1 || 0) }
                      </span>
                    </div>
                  ` : '' }

                  <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                    <span style="flex:0.5; font-size:9px;"><strong>IVA Pleno:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_iva || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_iva || 0) }
                    </span>
                  </div>
                </div>
                ${bloqueAdicionales}
              ` : ``}

              ${this.tipoExportable =='suministros' ? `
                <div style="text-align:start; width:50%; padding:10px; border:1px solid black;">
                  <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                    <span style="flex:0.5; font-size:9px;"><strong>Costo Directo:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.costo_directo || 0) }
                    </span>
                  </div>

                  ${ (costos_totales.valor_descuento != "0.00" || costos_totales.porcentaje_descuento != "0.00") ? `
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Descuento:</strong></span>
                      <span style="flex:0.3; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                        }).format(costos_totales.porcentaje_descuento || 0) }%
                      </span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.valor_descuento || 0) }
                      </span>
                    </div>
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Subtotal:</strong></span>
                      <span style="flex:0.3;"></span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.sub_total_1 || 0) }
                      </span>
                    </div>
                  ` : '' }

                  <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                    <span style="flex:0.5; font-size:9px;"><strong>IVA Pleno:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_iva || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_iva || 0) }
                    </span>
                  </div>
                </div>
                ${bloqueAdicionales}
              ` : ``}

              ${this.tipoExportable =='general' && id_tipo_iva == 2 ? `
                <div style="text-align: start; width: 50%; padding:10px; border: 1px solid black;">
                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Costo Directo:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.costo_directo || 0) }
                    </span>
                  </div>

                  ${ (costos_totales.valor_descuento != "0.00" || costos_totales.porcentaje_descuento != "0.00") ? `
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Descuento:</strong></span>
                      <span style="flex:0.3; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 2
                        }).format(costos_totales.porcentaje_descuento || 0) }%
                      </span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.valor_descuento || 0) }
                      </span>
                    </div>
                    <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                      <span style="flex:0.5; font-size:9px;"><strong>Sub Total:</strong></span>
                      <span style="flex:0.3;"></span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.sub_total_1 || 0) }
                      </span>
                    </div>
                  ` : '' }

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Administracion:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_administracion || 0) }%
                    </span>
                    <span  style="flex:1;font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_administracion || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Imprevistos:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_imprevistos || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_imprevistos || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Utilidad:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_utilidad || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_utilidad || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Sub Total:</strong></span>
                    <span style="flex:0.3;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.sub_total_2 || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>IVA Utilidad:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_iva || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_iva || 0) }
                    </span>
                  </div>
                </div>
              ` : ``}

              ${this.tipoExportable =='instalacion' ? `
                <div style="text-align: start; width: 50%; padding:10px; border: 1px solid black;">
                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Costo Directo:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.costo_directo || 0) }
                    </span>
                  </div>

                  ${ (costos_totales.valor_descuento != "0.00" || costos_totales.porcentaje_descuento != "0.00") ? `
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Descuento:</strong></span>
                      <span style="flex:0.3; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 2
                        }).format(costos_totales.porcentaje_descuento || 0) }%
                      </span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.valor_descuento || 0) }
                      </span>
                    </div>
                    <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                      <span style="flex:0.5; font-size:9px;"><strong>Sub Total:</strong></span>
                      <span style="flex:0.3;"></span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.sub_total_1 || 0) }
                      </span>
                    </div>
                  ` : '' }

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Administracion:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_administracion || 0) }%
                    </span>
                    <span  style="flex:1;font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_administracion || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Imprevistos:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_imprevistos || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_imprevistos || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Utilidad:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_utilidad || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_utilidad || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; border-bottom: 1px dashed #b3b3b3; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>Sub Total:</strong></span>
                    <span style="flex:0.3;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.sub_total_2 || 0) }
                    </span>
                  </div>

                  <div style="padding:5px; display:flex;">
                    <span style="flex:0.5; font-size:9px;"><strong>IVA Utilidad:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;">
                      ${ new Intl.NumberFormat("es-CO", {
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 2
                      }).format(costos_totales.porcentaje_iva || 0) }%
                    </span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.valor_iva || 0) }
                    </span>
                  </div>
                </div>
              ` : ``}

              ${this.tipoExportable =='general' && id_tipo_iva == 4 ? `
                <div style="text-align:start; width:50%; padding:10px; border:1px solid black;">
                  <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                    <span style="flex:0.5; font-size:9px;"><strong>Costo Directo:</strong></span>
                    <span style="flex:0.3; font-size:9px; text-align:right;"></span>
                    <span style="flex:1; font-size:9px; text-align:right;">
                      ${new Intl.NumberFormat("es-CO", {
                        style: "currency",
                        currency: "COP",
                        minimumFractionDigits: 0, 
                        maximumFractionDigits: 0 
                      }).format(costos_totales.costo_directo || 0) }
                    </span>
                  </div>

                  ${ (costos_totales.valor_descuento != "0.00" || costos_totales.porcentaje_descuento != "0.00") ? `
                    <div style="padding:5px; border-bottom:1px dashed #b3b3b3; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Descuento:</strong></span>
                      <span style="flex:0.3; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 2
                        }).format(costos_totales.porcentaje_descuento || 0) }%
                      </span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${ new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.valor_descuento || 0) }
                      </span>
                    </div>
                    <div style="padding:5px; display:flex; align-items:center;">
                      <span style="flex:0.5; font-size:9px;"><strong>Sub Total:</strong></span>
                      <span style="flex:0.3;"></span>
                      <span style="flex:1; font-size:9px; text-align:right;">
                        ${new Intl.NumberFormat("es-CO", {
                          style: "currency",
                          currency: "COP",
                          minimumFractionDigits: 0, 
                          maximumFractionDigits: 0 
                        }).format(costos_totales.sub_total_1 || 0) }
                      </span>
                    </div>
                  ` : '' }

                </div>
              ` : ``}
            </div>

            <div style="width: 95%; display: flex; margin-top:10px;">
              <div style="text-align: left; padding-left:10px; width: 50%;"></div>
              <div style="text-align: start; width: 50%; padding-left:10px; padding-right:10px; border: 1px solid black; ">
                <div style="padding:5px; display: flex; justify-content: space-between;">
                  <span style="margin: 0; font-size: 12px;"><strong>TOTAL: </strong></span>
                  <span style="margin: 0; font-size: 12px;">
                    ${new Intl.NumberFormat("es-CO", {
                      style: "currency",
                      currency: "COP",
                      minimumFractionDigits: 0, 
                      maximumFractionDigits: 0 
                    }).format(costos_totales.valor_total || 0) }
                  </span>
                </div>
              </div>
            </div>
            ${bloqueAdicionales}
          `;

          let pageNumber =1;
          const crearSalto = (num) => `
            <div class="salto"></div>
              <div class="pagina">
                <div style="width:95%; display:flex; justify-content:space-between; font-size:9px; margin-top:20px; margin-bottom:10px; padding-top:5px; align-items:center; border-bottom:1px solid black;">
                  <div style="text-align:left;">
                    <p style="margin:0;">Cotización: ${encabezado_codigo}</p>
                  </div>  
                  <div style="text-align:center; margin-left:80px; flex-grow:1;">
                    <p style="margin:0;">Página: ${num}</p>
                  </div>
                  <div style="text-align:right;">
                    <p style="margin:0;">Fecha de generación: ${fechaFormateada}</p>
                  </div>
                </div>
              </div>
              `;

        const condicionesUsoHTML = `
        <div class="pagina">
          <div style="width: 100%; display: flex; margin-top:20px;">
            <div style="width: 95%; font-size: 9px; text-align: center; border: 1px solid black; padding: 4px; box-sizing: border-box;">
              <p style="margin: 0; font-weight: bold;">CONDICIONES DE VENTA: </p>
              <p style="margin: 2px 0; padding:10px;">            1. PLAZO DE ENTREGA TOTAL: _91_ DIAS_ El programa de montaje se definirá entre las partes de acuerdo con el avance de la obra civil. Los vanos deberán estar correctamente nivelados y plomados. El cumplimiento del plazo dependerá del cumplimiento en el pago del anticipo y cortes parciales de obra. Las obras adicionales generan plazos adicionales, no inferiores a 45 días para producción e instalación.
              2.    FORMA DE PAGO:  Un anticipo del 60% del valor total antes de IVA pagadero contra cuenta de cobro en un plazo no mayor a 15 días a la fecha de presentación; un 20% mediante facturas de despacho de material a obra; un 20% mediante cortes mensuales de obra instalada debidamente facturados. A cada uno de las facturas se les amortizará proporcionalmente el anticipo recibido.  El fondo de retención en garantía será el 5% del valor total de cada factura antes de IVA, esta suma se retendrá hasta máximo 60 días posterior a la firma del acta de entrega y liquidacion del contrato
              El contratante deberá entregar el acta de liquidación del contrato en un plazo máximo de 30 días después de terminados los trabajos de instalación, a partir del día 31 el contratante facultará a Ventanar para elaborar el acta de liquidación y presentarla para su revisión y aprobación; el Contratante tendrá 10 días para presentar las observaciones a que haya lugar, vencido este término, si no se presentan observaciones, Ventanar quedará facultado para ajustar las pólizas del contrato y concluir el proceso de liquidación.  
              En el contrato deberá establecerse el procedimiento para presentar los cortes mensuales de obra instalada, el cual será el siguiente: Se presentará al representante del contratante en la obra, dentro de los cinco primeros días (1-5) de cada mes, un acta de avance de obra instalada; éste tendrá 10 días calendario para efectuar la revisión, y hacer la devolución o aprobación del corte. Una vez aprobado el corte por el representante del contratante o vencido el término para revisión, no habiéndose presentado observaciones o devolución del corte entregado, se procederá a elaborar y entregar la factura correspondiente. 
              La factura deberá ser pagada a más tardar en los 15 días siguientes a su presentación. Si el contratante ha dispuesto un procedimiento interno para facturación, deberá informarlo por escrito previo a la firma del contrato.Se facturará el valor de la obra efectivamente contratada, multiplicando el área instalada por el valor unitario por m2 del ítem respectivo. En caso de que surjan ítems adicionales, se cobrarán de manera análoga liquidando el área instalada por el valor del m2 del ítem contratado que más se le parezca en diseño y dimensiones.Suspensión de obra y pago de intereses: El incumplimiento en la forma de pago ocasionará la suspensión de la obra y pago de intereses moratorios por el tiempo que exista retraso en los pagos. Los plazos de ejecución serán prorrogados en un tiempo igual al que haya suspensión de actividades (fabricación o instalación) ocasionados por incumplimiento del contratante.


              3.    VALIDEZ DE LA PROPUESTA Y VIGENCIA DE LOS PRECIOS CONTRATADOS: La validez de la Oferta es de 30 días calendario.  Una vez suscrito el Contrato y pagado el anticipo, los precios se mantendrán firmes siempre y cuando el plazo contractual no sea ampliado a más del doble del original por causas imputables al Contratante, en cuyo caso los precios de los elementos pendientes de pago deberán ser actualizados.


              4. CONDICIONES DE ENTREGA DE LA OBRA: Los productos ofertados deberán ser evaluados por el Contratante conforme a las normas técnicas NSR 10 y GTC 118. Teniendo en cuenta que los procedimientos de evaluación de calidad, idoneidad, tolerancias, etc. deberán ser los establecidos en la normatividad en comento.


              5. GARANTÍA: GENERAL: Art. 8º de la Ley 1480 de 2011. Es de un año contado a partir de la fecha de entrega en los términos previstos en el Manual de Garantía de Ventanar, y previo cumplimiento del Manual de Uso y Cuidado del Producto. Los manuales pueden ser consultados en la página www.ventanar.com <http://www.ventanar.com> (<http://ventanar.com/empresa/manuales-de-garantia/>). NOTA 1: Existen garantías especiales para algunos productos las cuales pueden ser consultadas en el mismo link.


              6.    PERSONAL DE OBRA:
              La presente cotización incluye dentro de sus costos como personal para la administración y desarrollo del proyecto de construcción y montaje de ventaneria, 1 inspector SST de tiempo completo (solo durante los procesos de montaje), 1 residente de proyecto de tiempo completo que se encargará de la dirección del proyecto, asistencia a comités de obra, elaboración de cortes y facturación de proyecto, personal idóneo y suficiente para desarrollar el cronograma de montaje. 
              *En caso de requerir personal administrativo adicional por solicitud del cliente este quedará indicado en cantidad, tiempo máximo de permanencia en obra y costo al final del valor de la presente cotización.
              *En el caso de requerir una mayor permanencia en obra del personal administrativo, por causas aducidas a atrasos por parte del contratante. los valores adicionales a incluir en el otro si de modificación de plazo contractual son:

              RESIDENTE DE OBRA TIEMPO COMPLETO   $5.500.000 POR MES
              SUPERVISOR DE OBRA TIEMPO COMPLETO $4.600.000 POR  MES
              SUPERVISOR SST $4.600.000 POR MES
              La cotización incluye el proceso de montaje (esta actividad será realizada por subcontratistas - personas jurídicas o naturales- de Ventanar quienes cuentan con contratos de tipo civil y comercial amparados con pólizas de cumplimiento y responsabilidad civil extracontractual). Dentro de la cotización NO se tienen contemplados horarios de trabajos en fines de semana u horas extras diferentes a los horarios ordinarios jornadas -diurnas de lunes a viernes de 7:00 am a 5:00 pm y sábados de 7:00am a 12 m.


              7.    OBSERVACIONES:
              7.1. Cuando se instalan elementos en sistema de empotramiento en placa, losa, muro, viga o poyo, Ventanar colocará el cristal centrado en la ranura, calzado en el fondo con tramos de empaque de sección rectangular o similar. el contratante deberá rellenar la ranura con grouting o mortero fluido plástico.
              7.2. La cotización SI incluye sellos de silicona donde la junta sea INFERIOR< a 6mm. (por una cara)
              7.3. La cotización _SI_ incluye película de protección por _UNA_ cara (externa del vidrio).
              Se aclara que la vida útil de este elemento es de 6 meses para espacios interiores y de 3 meses cuando está expuesta al sol y la lluvia. Después de este tiempo es muy difícil el retiro de la película. El retiro de la película, en cualquier caso, será por cuenta del Contratante salvo en los casos en los que la cotización incluya aseo final de obra.
              7.4 La tornillería cotizada es en acero inox.
              7.5 Una vez aprobada la oferta se deberá firmar un contrato de construcción, en el mismo se deberá indicar que los plazos de ejecución propuestos inician cuando se haya firmado el acta de vanos; documento necesario para garantizar la correcta fabricación de nuestros productos o en su defecto la obra deberá suministrar las medidas de vanos definitivas firmadas por el Cliente. Esta acta de vanos deberá tener medidas unificadas entre las ventanas de la misma ubicación por pisos o entre las ventanas que sean iguales en todo el proyecto, lo cual es una condición para cumplir con el tiempo de suministro propuesto, de lo contrario el tiempo de ejecución será mayor.
              7.6 Los precios de esta cotización estarán vigentes siempre que la TRM no varíe más o menos el 10% del cambio vigente a la fecha de la misma cotización; y hasta máximo 1 año después de firmado el contrato.
              7.7 Los herrajes y accesorios incluidos en la cotización son de línea aprobados por sistema.  Cualquier cambio en los mismos, requiere pruebas de funcionamiento, revisión en costos y tiempos de entrega diferentes a los establecidos en las condiciones

              * Atención!!!:
              Los elementos detallados en esta cotización son de propiedad de VENTANAR S.A.S mientras NO hayan sido pagados en su totalidad.
              Abstenerse de realizar pagos en efectivo directamente al personal de la empresa, éstos deben realizarse únicamente en consignaciones a las cuentas bancarias de la compañía que se estipulan en las cuentas de cobro y/ o facturas.
              En los eventos en que existe invitación a cotizar con pliego de condiciones y/o términos de referencia los términos de garantía serán ajustados dependiendo de cada documento.</p>
            </div>
          </div>
          <div style="display: flex; justify-content: space-around; margin-top: 50px; width: 95%;">
            <div style="text-align: center;">
              <div style="border-bottom: 1px solid #000; width: 150px; margin: 0 auto 0 auto;"></div>
              <p style="margin: 0; font-size:10px">SILVIA NOVOA</p>
            </div>
            <div style="text-align: center;">
              <div style="border-bottom: 1px solid #000; width: 150px; margin: 0 auto 0 auto;"></div>
              <p style="margin: 0; font-size:10px">FIRMA QUIEN RECIBE</p>
            </div>
          </div>
          <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
            <div style="text-align: left;">
              <p style="margin: 0;">Documento generado automáticamente</p>
            </div>
            <div style="text-align: right;">
              <p style="margin: 0;">Skala - Sodeker SAS</p>
            </div>
          </div>
        </div>
          `;

          let largoEncabezado = this.medirBloque(htmlPagina1);
          largoHoja = largoHoja - largoEncabezado;
          bloquesPaginas.push(htmlPagina1);

          items.forEach((item, i) => {
            const htmlItem = crearItemHTML(item, i); 
            altoItem = this.medirBloque(htmlItem); 

            if (altoItem > largoHoja) {
              pageNumber ++
              bloquesPaginas.push(crearSalto(pageNumber)); 
              largoHoja = 240; 
            }

            bloquesPaginas.push(htmlItem); 
            largoHoja -= altoItem;
          });

          altoItem = this.medirBloque(bloqueResumenTotales); 
          if (altoItem > largoHoja) {
              pageNumber ++
              bloquesPaginas.push(crearSalto(pageNumber)); 
              largoHoja = 240; 
          }
          bloquesPaginas.push(bloqueResumenTotales); 
          pageNumber ++
          bloquesPaginas.push(crearSalto(pageNumber)); 
          bloquesPaginas.push(condicionesUsoHTML); 

          const Contenido = `
            <style>
              .salto {
                page-break-after: always;
                width: 100%;
              }
              .salto:last-child {
                page-break-after: auto;
              }
            </style>
            ${bloquesPaginas.join("")}
          `;

          const div = document.createElement("div");
          div.id = "pdf-content";
          div.style.width = "100%";
          div.innerHTML = Contenido;
          document.body.appendChild(div);

          const opciones = {
            margin: [10, 10, 10, 0],
            filename: fileName,
            image: { type: "jpeg", quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: {
              unit: "mm",
              format: "a4",
              orientation: "portrait",
            },
          };

          html2pdf()
            .from(div)
            .set(opciones)
            .save()
            .then(() => {
              document.body.removeChild(div);
            });
        }, 300);
      });
    },

    medirBloque(htmlString) {
      // Crear contenedor temporal
      const temp = document.createElement("div");
      temp.style.position = "absolute";
      temp.style.visibility = "hidden";
      temp.style.width = "95%"; // mismo ancho que en el PDF
      temp.innerHTML = htmlString;

      document.body.appendChild(temp);

      // Medir altura en píxeles
      const heightPx = temp.getBoundingClientRect().height;

      // Convertir a milímetros
      const pxToMm = 0.264583;
      const heightMm = heightPx * pxToMm;

      // Limpiar
      document.body.removeChild(temp);

      return heightMm;
    },



    ObtenerDetallesCostosCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersionSeleccionada
      };

      vue_global.ajax_peticion("ObtenerDetallesCostosCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.resumenCostos = respuesta.resumen;
            this.totalesCostos = respuesta.totales;
          }
        }
      ])
    },

    AbrirModalCostosItem(idItem, referencia, tipoCostos) {
      this.tipoCostos = tipoCostos;
      
      if (tipoCostos == 'unitario') {
        this.mostrarCostosItem.referenciaItem = referencia;
        this.mostrarCostosItem.mostrarCostos = true;

        const item = this.$refs.cotizacionItems.itemsMostrar.find(item => item.id == idItem);
        this.mostrarCostosItem.infoItem = item;

        setTimeout(() => {
          this.mostrarCostosItem.mostrarCostos = true;
        }, 500);

        $("#modal-costos-item").modal("show");
        this.tipoVisualizadorCostos = 'unitario';
        this.mostrarCostosItem.idItemCotizacionMostrarCostos = idItem;
        setTimeout(() => {
          this.$refs["detalles-costos-item"].ObtenerCostosItemCotizacion();
        }, 500);

      } else if (tipoCostos == 'total') {
        this.mostrarCostosItem.referenciaItem = 'Totales';
        this.mostrarCostosItem.mostrarCostos = true;

        setTimeout(() => {
          this.mostrarCostosItem.mostrarCostos = true;
        }, 500);

        $("#modal-costos-item").modal("show");
        this.mostrarCostosItem.idItemCotizacionMostrarCostos = null;
        setTimeout(() => {
          this.$refs["detalles-costos-item"].ObtenerCostosTotalesCotizacion();
        }, 500);
      }
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    EmpezarRevisionCotizacion() {
      Swal.fire({
        icon: 'warning',
        title: '¿Está seguro de empezar la revisión?',
        text: 'La revisión de la cotización se iniciará.',
        showCancelButton: true,
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
      }).then((result) => {
        if (result.isConfirmed) {
          
          const registro = {
            idCotizacion: this.idCotizacion,
            estado: 2 // Estado 2 para "En revisión"
          };
    
          vue_global.ajax_peticion("CambiarEstadoCotizacion", registro, [
            (respuesta) => {
              if (respuesta.status == 'success') {
                this.MostrarCotizacion(this.idVersionSeleccionada);
                Swal.fire({
                  icon: 'success',
                  title: 'Éxito',
                  text: 'La cotización ha sido puesta en revisión.',
                  timer: 1500,
                });

              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: respuesta.mensaje,
                  confirmButtonText: 'Aceptar',
                });
              }
            }
          ]);


        }
      });

    },

    AprobarCotizacion() {
      Swal.fire({
        icon: 'warning',
        title: '¿Está seguro de aprobar la cotización?',
        text: 'La cotización será aprobada y no podrá ser modificada.',
        showCancelButton: true,
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
      }).then((result) => {
        if (result.isConfirmed) {
          
          const registro = {
            idCotizacion: this.idCotizacion,
            estado: 3 // Estado 3 para "Aprobado"
          };
    
          vue_global.ajax_peticion("CambiarEstadoCotizacion", registro, [
            (respuesta) => {
              if (respuesta.status == 'success') {
                this.MostrarCotizacion(this.idVersionSeleccionada);
                Swal.fire({
                  icon: 'success',
                  title: 'Éxito',
                  text: 'La cotización ha sido aprobada.',
                  timer: 1500,
                });

                let asunto = `Cotización aprobada - ${respuesta.codigo_cotizacion}`;
                const urlBase = window.location.origin;
                const enlace = `${urlBase}/cotizaciones?id=${this.idCotizacion}`;
                let cuerpoBoton = `
                  <div style="text-align: center; margin: 20px 0;">
                    <a href="${enlace}"
                    style="background-color: #3577f1; color: white; padding: 12px 24px; text-decoration: none;
                            border-radius: 6px; display: inline-block; font-weight: bold;">
                        Ir a Skala
                    </a>
                  </div>
                `;
                let cuerpoMensaje = `
                  <p>Se ha aprobado la cotización y ya se encuentra disponible para revisión. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
                  <p><strong>Código: </strong> ${respuesta.codigo_cotizacion}</p>
                  <p><strong>Obra: </strong> ${respuesta.obra}</p>
                  ${cuerpoBoton}
                `;

                vue_global.enviar_correo_estandar(
                  respuesta.correos,
                  asunto,
                  cuerpoMensaje
                );
        
                // nueva notificacion
                let tipoNotificacion = 'alerta';
                let tituloNotificacion = 'Cotización aprobada';
                let mensajeNotificacion = `Se ha aprobado la cotización: ${respuesta.codigo_cotizacion} - ${respuesta.obra}`;
                let modulo = 'cotizaciones';
                let idRegistro = this.idCotizacion;

                vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, respuesta.correos, idRegistro);
        

              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: respuesta.mensaje,
                  confirmButtonText: 'Aceptar',
                });
              }
            }
          ]);
        }
      });
    },

    RechazarCotizacion() {
      Swal.fire({
        icon: 'warning',
        title: '¿Está seguro de rechazar la cotización?',
        text: 'La cotización será rechazada y no podrá ser modificada.',
        showCancelButton: true,
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
      }).then((result) => {
        if (result.isConfirmed) {
          
          const registro = {
            idCotizacion: this.idCotizacion,
            estado: 4 // Estado 4 para "Rechazado"
          };
    
          vue_global.ajax_peticion("CambiarEstadoCotizacion", registro, [
            (respuesta) => {
              if (respuesta.status == 'success') {
                this.MostrarCotizacion(this.idVersionSeleccionada);
                Swal.fire({
                  icon: 'success',
                  title: 'Éxito',
                  text: 'La cotización ha sido rechazada.',
                  timer: 1500,
                });

              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: respuesta.mensaje,
                  confirmButtonText: 'Aceptar',
                });
              }
            }
          ]);
        }
      });
    },

    DuplicarVersionCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idVersion: this.idVersionSeleccionada
      };

      vue_global.ajax_peticion("DuplicarVersionCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.EditarCotizacion();
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: respuesta.mensaje,
              confirmButtonText: 'Aceptar',
            });
          }
        }
      ]);
    },  
    
    /**
     * Es una función que se ejecuta cuando se monta el componente de versiones
     * Funcion para montar la cotizacion cuando se selecciona una version
     */
    onVersionesMounted(idVersion) {
      this.idVersionSeleccionada = idVersion;
      this.MostrarCotizacion(idVersion);
    },

    DuplicarCotizacion() {


      Swal.fire({
        icon: 'warning',
        title: '¿Está seguro de duplicar la cotización desde la versión seleccionada?',
        text: 'La cotización será duplicada y no podrá ser modificada.',
        showCancelButton: true,
        confirmButtonText: 'Aceptar',
        cancelButtonText: 'Cancelar',
      }).then((result) => {
        if (result.isConfirmed) {
          const registro = {
            idVersion: this.idVersionSeleccionada
          };
          
          vue_global.ajax_peticion("DuplicarCotizacion", registro, [
            (respuesta) => {
              if (respuesta.status == 'success') {
                this.Volver();
              }
            }
          ]);
        }
      });
    },

    MostrarCostosUnitarios() {
      this.tipoVisualizadorCostos = 'unitario';
    },

    MostrarDetallesVenta() {
      this.tipoVisualizadorCostos = 'detalle venta';
    },

    AbrirModalParticipantes(tipo) {
      this.tipoModalParticipantes = tipo;
      $("#modal-participantes-cotizacion").modal("show");
      this.ListarParticipantes();
    },

    ListarParticipantes() {
      vue_global.ajax_peticion("ListarParticipantesCotizacion", { idCotizacion: this.idCotizacion }, [
        (respuesta) => {
          this.informacionGeneral.participantes = respuesta.participantes_seleccionados;
          this.participantesParaSeleccion = respuesta.participantes_para_seleccion;
        }
      ]);
    },

    AgregarParticipanteCotizacion() {
      const idParticipante = $('#participante-cotizacion').val();
      if (idParticipante == 0) return;
      vue_global.ajax_peticion("AgregarParticipanteCotizacion", { idCotizacion: this.idCotizacion, idUsuario: idParticipante }, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            Swal.fire({
              icon: 'success',
              title: 'Éxito',
              text: 'Participante agregado exitosamente.',
              timer: 1500,
            });
            this.informacionGeneral.participantes.push({ id: idParticipante, nombre_usuario: this.participantesParaSeleccion.find(participante => participante.id == idParticipante).nombre_usuario });
          }
        }
      ]);
    },

    EliminarParticipanteCotizacion(id) {
      vue_global.ajax_peticion("EliminarParticipanteCotizacion", { idCotizacion: this.idCotizacion, idUsuario: id }, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.informacionGeneral.participantes = this.informacionGeneral.participantes.filter(participante => participante.id_usuario != id);
            // this.ListarParticipantes();
            Swal.fire({
              icon: 'success',
              title: 'Éxito',
              text: 'Participante eliminado exitosamente.',
              timer: 1500,
            });
          }
        }
      ]);
    },

    initializeSelect2() {
      $('#participante-cotizacion').select2({
        dropdownParent: $("#modal-participantes-cotizacion"),
      });
    },

  },
  computed: {},
  props: ["idCotizacion", "tipoVista", "tipoUser"],
  async mounted() {
    // this.ObtenerDetallesCostosCotizacion();
    this.$nextTick(() => {
      this.initializeTabs();
      this.initializeSelect2();
    });
  },
  template: /* vue-html */ `
  <div id="mostrar-cotizacion" class="container-fluid">
    <div class="row" >
      <div class="col-lg-12">
        <div class="card mt-n4 mx-n4">
          <div :class="isVersionActual ? 'bg-soft-info' : 'bg-soft-danger'">
            <div class="card-body pb-0 px-4">
              <div class="row mb-3">
                <div class="col-md">
                  <div class="row align-items-center g-3">
                    <div class="col-md">
                      <div>
                        <h4 class="fw-bold">
                          <i class="bx bx-left-arrow-alt" style="font-size: 20px; cursor: pointer" @click="Volver()"></i>&nbsp;
                          Cotización # 
                          {{ informacionGeneral.codigo
                            ? informacionGeneral.codigo
                            : 'SIN CÓDIGO' 
                          }} - V01
                        </h4>
                        <div class="hstack gap-3 flex-wrap">
                          <div>
                            <i class="ri-building-line align-bottom me-1"></i> {{ informacionGeneral.cliente }}
                          </div>
                          <div class="vr"></div>
                          <div>Fecha creación : <span class="fw-medium">{{ informacionGeneral.fechaCreacion }}</span>
                          </div>
                          <div class="vr"></div>
                          <div>Fecha aprobación : <span class="fw-medium">{{ informacionGeneral.fechaCreacion }}</span>
                          </div>
                          <div class="vr"></div>
                          <div class="badge rounded-pill bg-dark fs-12" v-if="informacionGeneral.estado == 0" >BORRADOR</div>
                          <div class="badge rounded-pill bg-info fs-12" v-if="informacionGeneral.estado == 1" >CREADO</div>
                          <div class="badge rounded-pill bg-warning fs-12" v-if="informacionGeneral.estado == 2" >EN REVISIÓN</div>
                          <div class="badge rounded-pill bg-success fs-12" v-if="informacionGeneral.estado == 3" >APROBADO</div>
                          <div class="badge rounded-pill bg-danger fs-12" v-if="informacionGeneral.estado == 4" >RECHAZADO</div>
                          <div class="badge rounded-pill bg-danger fs-12" v-if="informacionGeneral.estado == 5" >ANULADO</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-auto">
                  <div class="hstack gap-1 flex-wrap">
                    <button type="button" class="btn py-0 fs-16 text-body">
                      <i class="ri-share-line"></i>
                    </button>
                    <button type="button" class="btn py-0 fs-16 text-body">
                      <i class="ri-flag-line"></i>
                    </button>
                  </div>
                </div>
              </div>
              <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                <li class="nav-item" role="presentation">
                  <a class="nav-link fw-semibold active" data-bs-toggle="tab" href="#project-overview" role="tab" aria-selected="true"> Resumen </a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#tab-detalles" role="tab" aria-selected="true" @click="ObtenerDetallesCostosCotizacion()"> Detalles </a>
                </li>
                <li class="nav-item" role="presentation">
                  <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-seguimientos" role="tab" aria-selected="false" tabindex="-1"> Seguimientos </a>
                </li>
              </ul>
            </div>
            <!-- end card body -->
          </div>
        </div>
        <!-- end card -->
      </div>
      <!-- end col -->
    </div>
    <!-- end row -->
    <div class="row">
      <div class="col-lg-12">
        <div class="tab-content text-muted">
          <div class="tab-pane fade active show" id="project-overview" role="tabpanel">
            <div class="row">
              <div class="col-xl-9 col-lg-8">
                <div class="card">
                  <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Información general</h4>
                    <div class="flex-shrink-0">
                      <div class="dropdown card-header-dropdown">
                        <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <span class="text-muted">Acciones <i class="mdi mdi-chevron-down ms-1"></i>
                          </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                          <a class="dropdown-item" href="#!" v-if="informacionGeneral.estado == 1 && tipoUser == 'admin' " @click="EmpezarRevisionCotizacion()"> 
                            <i class="ri ri-time-line fs-16 align-middle"></i> Empezar revisión
                          </a>
                          <a class="dropdown-item text-success" href="#!" v-if="informacionGeneral.estado == 2 && tipoUser == 'admin' " @click="AprobarCotizacion()"> 
                            <i class="ri ri-checkbox-circle-line fs-16 align-middle"></i> Aprobar 
                          </a>
                          <a class="dropdown-item text-danger" href="#!" v-if="informacionGeneral.estado == 2 && tipoUser == 'admin'" @click="RechazarCotizacion()"> 
                            <i class="ri ri-close-circle-line fs-16 align-middle"></i> Rechazar 
                          </a>
                          <a class="dropdown-item" href="#!" @click="EditarCotizacion()" v-if="informacionGeneral.estado == 0 || informacionGeneral.estado == 1"> 
                            <i class="ri ri-pencil-line fs-16 align-middle"></i> Editar 
                          </a>
                          <a class="dropdown-item" href="#!" @click="DuplicarVersionCotizacion()" v-if="informacionGeneral.estado == 3 || informacionGeneral.estado == 4" > 
                            <i class="ri ri-pencil-line fs-16 align-middle"></i> Crear nueva versión 
                          </a>
                          <a class="dropdown-item" href="#!" @click="DuplicarCotizacion()"> 
                            <i class="ri  ri-file-copy-line fs-16 align-middle"></i> Duplicar cotización
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Cliente</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.cliente }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Proyecto</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.proyecto }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Ciudad</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.ciudad }}</p>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Dirección</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.direccion }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Clasificación cotización</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.clasificacionCotizacion }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Clasificación obra</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.clasificacionObra }}</p>
                      </div>
                    </div>


                    <div class="row">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Iva aplicado</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.ivaAplicado }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Valor estimado</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.valorEstimado }}</p>
                      </div>
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Color Aluminio</h6> 
                        <p class="text-uppercase">{{ informacionGeneral.colorAluminio }}</p>
                      </div>
                    </div>

                    <div class="row mb-3">
                      <div class="col-4">
                        <h6 class="mb-1 fw-semibold">Participantes</h6> 
                        <div class="flex-grow-1">
                          <div class="avatar-group">
                            <a 
                              v-for="participante in informacionGeneral.participantes" 
                              :key="participante.id"
                              href="javascript: void(0);" 
                              class="avatar-group-item" 
                              data-bs-toggle="tooltip" 
                              data-bs-trigger="hover" 
                              data-bs-placement="top" 
                              :data-bs-original-title="participante.nombre_usuario"
                              @click="AbrirModalParticipantes('ver')"
                            >
                              <div class="avatar-xs">
                                <div :class="'avatar-title rounded-circle bg-' + obtenerColorParticipante(participante.id_usuario)">
                                  {{ obtenerIniciales(participante.nombre_usuario) }}
                                </div>
                              </div>
                            </a>
                            <a href="javascript: void(0);" @click="AbrirModalParticipantes('nuevo')" class="avatar-group-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" data-bs-original-title="Agregar Participantes">
                              <div class="avatar-xs">
                                <div class="avatar-title fs-16 rounded-circle bg-light border-dashed border text-primary"> + </div>
                              </div>
                            </a>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="row" v-if="informacionGeneral.notas">
                      <div class="col-12">
                        <h6 class="mb-1 fw-semibold">Notas</h6> 
                        <p>{{ informacionGeneral.notas }}</p>
                      </div>
                    </div>

                    <div class="pt-3 border-top border-top-dashed mt-3">
                      <div class="d-flex">
                        <h6 class="mb-3 fw-semibold text-uppercase">Recursos</h6>
                      </div>
                      <div class="row g-3">
                        <div class="col-xxl-6 col-lg-6">
                          <div class="border rounded border-dashed p-2">
                            <div class="d-flex align-items-center">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar-sm">
                                  <div :class="informacionGeneral.estado == 3 ? 'avatar-title bg-light text-success rounded fs-24' : 'avatar-title bg-light text-muted rounded fs-24'">
                                    <i class="ri-file-excel-2-line"></i>
                                  </div>
                                </div>
                              </div>
                              <div class="flex-grow-1 overflow-hidden">
                                <h5 class="fs-13 mb-1">
                                  <a href="#" class="text-body text-truncate d-block" >cotizacion.xls</a>
                                </h5>
                                <div>
                                  2.2MB [
                                  {{
                                    informacionGeneral.estado == 3
                                      ? 'Aprobado'
                                      : (informacionGeneral.estado == 4
                                        ? 'Rechazado'
                                        : 'Pendiente por aprobación')
                                  }}
                                  ]
                                </div>
                              </div>
                              <div class="flex-shrink-0 ms-2 px-3" v-if="informacionGeneral.estado == 3">
                                <div class="d-flex gap-1">
                                  <button type="button" class="btn btn-icon text-muted btn-sm fs-18" @click="ExportarExcelCotizacion('general')" v-if="informacionGeneral.isBeneficioTributario != 1">
                                    <i class="ri-download-2-line"></i>
                                  </button>
                                  <div class="flex-shrink-0" v-if="informacionGeneral.isBeneficioTributario == 1">
                                    <div class="dropdown card-header-dropdown">
                                      <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <span class="text-muted fs-16"><i class="ri-download-2-line align-middle"></i></span>
                                      </a>
                                      <div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">
                                        <a class="dropdown-item" href="#" @click="ExportarExcelCotizacion('general')">General</a>
                                        <a class="dropdown-item" href="#" @click="ExportarExcelCotizacion('suministros')">Suministro</a>
                                        <a class="dropdown-item" href="#" @click="ExportarExcelCotizacion('instalacion')">Instalación</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-xxl-4 col-lg-4" style="display: none;">
                          <div class="border rounded border-dashed p-2">
                            <div class="d-flex align-items-center">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar-sm">
                                  <div class="avatar-title bg-light text-success rounded fs-24">
                                    <i class="ri-file-excel-2-line"></i>
                                  </div>
                                </div>
                              </div>
                              <div class="flex-grow-1 overflow-hidden">
                                <h5 class="fs-13 mb-1">
                                  <a href="#" class="text-body text-truncate d-block" @click="ExportarExcelCotizacionClientes()">cotizacion_detalles.xls</a>
                                </h5>
                                <div>2.2MB</div>
                              </div>
                              <div class="flex-shrink-0 ms-2">
                                <div class="d-flex gap-1">
                                  <button type="button" class="btn btn-icon text-muted btn-sm fs-18" @click="ExportarExcelCotizacionClientes()">
                                    <i class="ri-download-2-line"></i>
                                  </button>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-xxl-6 col-lg-6">
                          <div class="border rounded border-dashed p-2">
                            <div class="d-flex align-items-center">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar-sm">
                                  <div :class="informacionGeneral.estado == 3 ? 'avatar-title bg-light text-danger rounded fs-24' : 'avatar-title bg-light text-muted rounded fs-24'">
                                    <i class="ri-file-ppt-2-line"></i>
                                  </div>
                                </div>
                              </div>
                              <div class="flex-grow-1 overflow-hidden">
                                <h5 class="fs-13 mb-1">
                                  <a href="#" class="text-body text-truncate d-block">cotizacion.pdf</a>
                                </h5>
                                <div>
                                  2.2MB [
                                  {{
                                    informacionGeneral.estado == 3
                                      ? 'Aprobado'
                                      : (informacionGeneral.estado == 4
                                        ? 'Rechazado'
                                        : 'Pendiente por aprobación')
                                  }}
                                  ]
                                </div>
                              </div>
                              <div class="flex-shrink-0 ms-2 px-3" v-if="informacionGeneral.estado == 3">
                                <div class="d-flex gap-1">
                                  <button type="button" class="btn btn-icon text-muted btn-sm fs-18" @click="ExportarPDFCotizacion('general')" v-if="informacionGeneral.isBeneficioTributario != 1">
                                    <i class="ri-download-2-line"></i>
                                  </button>
                                  <div class="flex-shrink-0" v-if="informacionGeneral.isBeneficioTributario == 1">
                                    <div class="dropdown card-header-dropdown">
                                      <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <span class="text-muted fs-16"><i class="ri-download-2-line align-middle"></i></span>
                                      </a>
                                      <div class="dropdown-menu dropdown-menu-end" data-popper-placement="bottom-end">
                                        <a class="dropdown-item" href="#" @click="ExportarPDFCotizacion('general')">General</a>
                                        <a class="dropdown-item" href="#" @click="ExportarPDFCotizacion('suministros')">Suministro</a>
                                        <a class="dropdown-item" href="#" @click="ExportarPDFCotizacion('instalacion')">Instalación</a>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!-- end row -->
                    </div>

                  </div>
                  <!-- end card body -->
                </div>
                <!-- end card -->
                <comp-cotizacion-items :id-cotizacion="idCotizacion" :tipo-vista="tipoVista" :id-version="idVersionSeleccionada" :is-version-actual="isVersionActual" ref="cotizacionItems"/>
              </div>
              <!-- ene col -->
              <div class="col-xl-3 col-lg-4">
                <comp-cotizacion-versiones 
                  :id-cotizacion="idCotizacion" 
                  :tipo-vista="tipoVista" 
                  ref="cotizacionVersiones" 
                  @mostrar-cotizacion="MostrarCotizacion" 
                  @versiones-mounted="onVersionesMounted"
                  @is-version-actual="(valor) => { isVersionActual = valor }"
                ></comp-cotizacion-versiones>
                <comp-cotizacion-totales :id-cotizacion="idCotizacion" :tipo-vista="tipoVista" :id-version="idVersionSeleccionada" ref="cotizacionTotales" @calcular-items="CalcularItems" />
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>
          <!-- end tab pane -->
          
          <div class="tab-pane fade" id="tab-detalles" role="tabpanel">
            <div class="card">
              <!-- card header -->
              <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Detalles - Costos</h4>
              </div>

              <div class="card-body px-1" style="margin-inline: 0px !important;">
                <div class="table-responsive">
                  <table class="table table-sm table-bordered table-nowrap table-hover table-striped">
                    <thead>
                      <!-- Encabezado de agrupación -->
                      <tr class="table-primary">
                        <th colspan="5" class="text-center" style="background-color: #e3f2fd; font-weight: bold; border-right: 2px solid #c1c1c1;">INFORMACIÓN GENERAL</th>
                        <th colspan="4" class="text-center" style="background-color: #fff3e0; font-weight: bold; border-right: 2px solid #c1c1c1;">VALORES VENTA ANTES DE IVA Y AIU</th>
                        <th colspan="5" class="text-center" style="background-color: #f3e5f5; font-weight: bold; border-right: 2px solid #c1c1c1;">MATERIALES</th>
                        <th colspan="3" class="text-center" style="background-color: #e8f5e8; font-weight: bold; border-right: 2px solid #c1c1c1;">PARÁMETROS</th>
                        <!--<th colspan="3" class="text-center" style="background-color: #fff3e0; font-weight: bold;">COSTOS FINAL</th>-->
                      </tr>
                      <!-- Encabezado de columnas -->
                      <tr>
                        <th scope="col" style="background-color: #e3f2fd;" class="pe-2">Tipo</th>
                        <th scope="col" style="background-color: #e3f2fd;" class="pe-2">Serie</th>
                        <th scope="col" style="background-color: #e3f2fd;" class="pe-2">Vidrio</th>
                        <th scope="col" style="background-color: #e3f2fd;" class="pe-2">Cant.</th>
                        <th scope="col" style="background-color: #e3f2fd; border-right: 2px solid #c1c1c1;" class="pe-2">Área</th>

                        <th scope="col" style="background-color: #fff3e0;" class="pe-2">% del total</th>
                        <th scope="col" style="background-color: #fff3e0;" class="pe-2">Precio. M2</th>
                        <th scope="col" style="background-color: #fff3e0;" class="pe-2">Precio. Unit</th>
                        <th scope="col" style="background-color: #fff3e0; border-right: 2px solid #c1c1c1;" class="pe-2">Precio. Total</th>

                        <th style="background-color: #f3e5f5;" class="pe-2">Ventanería</th>
                        <th style="background-color: #f3e5f5;" class="pe-2">Vidrios</th>
                        <th style="background-color: #f3e5f5;" class="pe-2">Perfiles</th>
                        <th style="background-color: #f3e5f5;" class="pe-2">Accesorios</th>
                        <th style="background-color: #f3e5f5; border-right: 2px solid #c1c1c1;" class="pe-2">Tot. Materiales</th>

                        <th scope="col" style="background-color: #e8f5e8;" class="pe-2">M.O ensamble</th>
                        <th scope="col" style="background-color: #e8f5e8;" class="pe-2">M.O instalación</th>
                        <th scope="col" style="background-color: #e8f5e8; border-right: 2px solid #c1c1c1;" class="pe-2">Inc + Viaticos + AIU</th>

                        <!--<th scope="col" style="background-color: #fff3e0;" class="pe-2">Costo M2</th>-->
                        <!--<th scope="col" style="background-color: #fff3e0;" class="pe-2">Costo Unit</th>-->
                        <!--<th scope="col" style="background-color: #fff3e0;" class="pe-2">Costo Total</th>-->
                      </tr>
                    </thead>
                    <tbody>
                      <tr style="cursor: pointer;" v-for="reg in resumenCostos" @click="AbrirModalCostosItem(reg.id, reg.referencia, 'unitario')">
                        <th scope="row" class="text-center">{{ reg.referencia }}</th>
                        <td>{{ reg.serie }}</td>
                        <td class="text-uppercase">{{ reg.vidrio }}</td>
                        <td class="text-center">{{ reg.cantidad }}</td>
                        <td style="border-right: 2px solid #c1c1c1;">{{ formatear_numeros(reg.area_total) }}</td>

                        <td>% {{ formatear_numeros(reg.porcentaje_equivalente_total) }}</td>
                        <td>$ {{ formatear_numeros(reg.valor_m2) }}</td>
                        <td>$ {{ formatear_numeros(reg.valor_unit) }}</td>
                        <td style="border-right: 2px solid #c1c1c1;">$ {{ formatear_numeros(reg.valor_total) }}</td>

                        <td>
                          <div class="d-flex justify-content-between align-items-center">
                            <span>$ {{ formatear_numeros(reg.vlr_total_ventaneria) }}</span>
                            <span class="text-muted fs-12 ms-2" style="margin-left:auto;">  ({{ formatear_numeros(reg.porcentaje_ventaneria) }}%)</span>
                          </div>
                        </td> 
                        <td>
                          <div class="d-flex justify-content-between align-items-center">
                            <span>$ {{ formatear_numeros(reg.vlr_total_vidrios) }}</span>
                            <span class="text-muted fs-12 ms-2" style="margin-left:auto;">  ({{ formatear_numeros(reg.porcentaje_vidrios) }}%)</span>
                          </div>
                        </td>
                        <td>
                          <div class="d-flex justify-content-between align-items-center">
                            <span>$ {{ formatear_numeros(reg.vlr_total_perfiles) }}</span>
                            <span class="text-muted fs-12 ms-2" style="margin-left:auto;">  ({{ formatear_numeros(reg.porcentaje_perfiles) }}%)</span>
                          </div>
                        </td>
                        <td>
                          <div class="d-flex justify-content-between align-items-center">
                            <span>$ {{ formatear_numeros(reg.vlr_total_accesorios) }}</span>
                            <span class="text-muted fs-12 ms-2" style="margin-left:auto;">  ({{ formatear_numeros(reg.porcentaje_accesorios) }}%)</span>
                          </div>
                        </td>



                        <td style="border-right: 2px solid #c1c1c1;">$ {{ formatear_numeros(reg.vlr_total_materiales) }}</td>

                        <td>
                          <div class="d-flex justify-content-between align-items-center">
                            <span>$ {{ formatear_numeros(reg.vlr_total_mano_obra_ensamble) }}</span>
                            <!--<span class="text-muted fs-12 ms-2" style="margin-left:auto;"> ({{ formatear_numeros(reg.porcentaje_mano_obra_ensamble) }}%)</span>-->
                          </div>
                        </td>

                        <td>
                          <div class="d-flex justify-content-between align-items-center">
                            <span>$ {{ formatear_numeros(reg.vlr_total_mano_obra_instalacion) }}</span>
                            <!--<span class="text-muted fs-12 ms-2" style="margin-left:auto;"> ({{ formatear_numeros(reg.porcentaje_mano_obra_instalacion) }}%)</span>-->
                          </div>
                        </td>

                        <td style="border-right: 2px solid #c1c1c1;">
                          <span>$ {{ formatear_numeros(reg.suma_incrementos) }}</span>
                        </td>

                        <!--<td>$ {{ formatear_numeros(reg.costo_m2) }}</td>--> 
                        <!--<td>$ {{ formatear_numeros(reg.costo_unitario) }}</td>-->
                        <!--<td>$ {{ formatear_numeros(reg.costo_total) }}</td>-->
                      </tr>
                    </tbody>
                    <tfoot style="background-color: #f1f1f173; cursor: pointer;" @click="AbrirModalCostosItem(totalesCostos.id, totalesCostos.referencia, 'total')">
                      <tr>
                        <th scope="col" colspan="3">Totales</th>
                        <td class="text-center" >{{ totalesCostos.cantidad }}</td>
                        <td style="border-right: 2px solid #c1c1c1;">{{ formatear_numeros(totalesCostos.area_total) }}</td>
                        <td>{{ formatear_numeros(totalesCostos.porcentaje_equivalente) }} %</td>
                        <td></td>
                        <td></td>
                        <td style="border-right: 2px solid #c1c1c1;">$ {{ formatear_numeros(totalesCostos.valor_total) }}</td>
                        <td >$ {{ formatear_numeros(totalesCostos.ventaneria) }}</td>
                        <td >$ {{ formatear_numeros(totalesCostos.vidrios) }}</td>
                        <td >$ {{ formatear_numeros(totalesCostos.perfiles) }}</td>
                        <td >$ {{ formatear_numeros(totalesCostos.accesorios) }}</td>
                        <td style="border-right: 2px solid #c1c1c1;">$ {{ formatear_numeros(totalesCostos.materiales) }}</td>
                        <td>$ {{ formatear_numeros(totalesCostos.mano_obra_ensamble) }}</td>
                        <td>$ {{ formatear_numeros(totalesCostos.mano_obra_instalacion) }}</td>
                        <td style="border-right: 2px solid #c1c1c1;">$ {{ formatear_numeros(totalesCostos.incrementos) }}</td>
                        <!--<td>$ {{ formatear_numeros(totalesCostos.costo_m2) }}</td>-->
                        <!--<td>$ {{ formatear_numeros(totalesCostos.costo_unitario) }}</td>--> 
                        <!--<td>$ {{ formatear_numeros(totalesCostos.costo_total) }}</td>-->
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- end tab pane -->
          <div class="tab-pane fade" id="project-seguimientos" role="tabpanel">
            <card-main-chats
              :key ="idCotizacion"
              :idui ="idCotizacion"
              :modulo ="'cotizaciones'"
              :tipo-user="tipoUser"
            >
            </card-main-chats>
          </div>



        </div>
      </div>
      <!-- end col -->
    </div>
    <!-- end row -->

    <div id="modal-costos-item" class="modal fade" tabindex="-1" aria-labelledby="modal-costos-item-label" aria-hidden="true" style="display: none;">
      <div class="modal-dialog" :class="tipoVisualizadorCostos == 'detalle venta' && tipoCostos != 'total' ? 'modal-xl' : ''">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title text-uppercase" id="modal-costos-item-label">{{ mostrarCostosItem.referenciaItem }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-0">

            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist" v-show="tipoCostos == 'unitario'">
              <li class="nav-item" role="presentation">
                <a :class="tipoVisualizadorCostos == 'unitario' ? 'active' : ''" class="nav-link py-2" data-bs-toggle="tab" id="filtro-unitario" href="#filtro-unitario" role="tab" aria-selected="" tabindex="-1" @click="MostrarCostosUnitarios()">
                  <i class=" ri-hand-coin-line me-1 align-bottom"></i> Costos Unitarios
                </a>
              </li>
              <li class="nav-item" role="presentation">
                <a :class="tipoVisualizadorCostos == 'detalle venta' ? 'active' : ''" class="nav-link py-2" data-bs-toggle="tab" id="filtro-detalle-venta" href="#filtro-detalle-venta" role="tab" aria-selected="" tabindex="-1" @click="MostrarDetallesVenta()">
                  <i class=" ri-currency-line me-1 align-bottom"></i> Detalle de venta
                </a>
              </li>
            </ul>
            
            
            <comp-cotizacion-mostrar-item
              v-show="tipoVisualizadorCostos == 'detalle venta' && tipoCostos == 'unitario'"
              :item="mostrarCostosItem.infoItem"
              :index="mostrarCostosItem.referenciaItem"
              :ocultar-referencia="true"
            ></comp-cotizacion-mostrar-item>
            
            <comp-cotizacion-detalles-costos-item 
              v-show="tipoVisualizadorCostos == 'unitario' || tipoCostos == 'total'"
              :id-cotizacion="idCotizacion"
              :id-item-cotizacion="mostrarCostosItem.idItemCotizacionMostrarCostos" 
              :tipo-costos="tipoCostos"
              :mostrar-info-item="true"
              :info-item="mostrarCostosItem.infoItem"
              key="detalles-costos-item"
              ref="detalles-costos-item"
              v-if="mostrarCostosItem.mostrarCostos"
            ></comp-cotizacion-detalles-costos-item>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

    <div id="modal-participantes-cotizacion" class="modal fade" tabindex="-1" aria-labelledby="modal-participantes-cotizacion-label" aria-hidden="true" style="display: none;">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modal-participantes-cotizacion-label">Participantes</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            
            <div class="row" v-show="tipoModalParticipantes == 'nuevo'">
              <div class="col-12">
                <label class="form-label">Participante</label>
                <div class="d-flex gap-2">
                  <div class="flex-grow-1">
                    <select class="form-select select2" id="participante-cotizacion">
                      <option value="0">Seleccione...</option>
                      <option v-for="participante in participantesParaSeleccion" :value="participante.id" class="text-uppercase">{{ participante.nombre_usuario }}</option>
                    </select>
                  </div>
                  <button class="btn btn-primary" @click="AgregarParticipanteCotizacion()">
                    <i class="ri-save-line"></i>
                  </button>
                </div>
              </div>
            </div>
            <hr v-show="tipoModalParticipantes == 'nuevo'">

            <div class="vstack gap-3">
              <div class="d-flex align-items-center" v-for="participante in informacionGeneral.participantes">
                <div class="avatar-xs flex-shrink-0 me-3">
                  <div :class="'avatar-title rounded-circle bg-' + obtenerColorParticipante(participante.id_usuario)">
                    {{ obtenerIniciales(participante.nombre_usuario) }}
                  </div>
                </div>
                <div class="flex-grow-1">
                  <h5 class="fs-13 mb-0">
                    <span class="text-body text-uppercase d-block">{{ participante.nombre_usuario }}</span>
                  </h5>
                </div>
                <div class="flex-shrink-0">
                  <div class="d-flex align-items-center gap-1">
                    <div class="dropdown">
                      <button class="btn btn-icon btn-sm fs-16 text-muted dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ri-more-fill"></i>
                      </button>
                      <ul class="dropdown-menu">
                        <li>
                          <a class="dropdown-item" href="javascript:void(0);" @click="EliminarParticipanteCotizacion(participante.id_usuario)">
                            <i class="ri-delete-bin-5-fill text-muted me-2 align-bottom"></i>Eliminar </a>
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>




          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-sm  btn-light" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
    </div>

    <comp-cotizacion-cambios-masivos
      :id-cotizacion="idCotizacion"
      key="cambios-masivos"
      ref="cambios-masivos"
      @mostrar-cotizacion="MostrarCotizacion"
    ></comp-cotizacion-cambios-masivos>

  </div>
  `,
});


                      // <div class="btn-group" role="group" aria-label="Basic radio toggle button group" style="margin-left: 15px; gap: 15px; ">
                      //   <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off">
                      //   <label class="btn btn-outline-secondary" for="btnradio1" @click="tipoExportable = 'general'">General</label>

                      //   <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off">
                      //   <label class="btn btn-outline-secondary" for="btnradio2" @click="tipoExportable = 'suministros'">Suministros</label>

                      //   <input type="radio" class="btn-check" name="btnradio" id="btnradio3" autocomplete="off">
                      //   <label class="btn btn-outline-secondary" for="btnradio3" @click="tipoExportable = 'instalacion'">Instalacion</label>
                      // </div>