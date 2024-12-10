Vue.component("comp-informe-obras-lineas", {
  data: function () {
      return {
        radicadosLineasProducion: [],
        paginaActualRadicadosLineasProducion: 0,
        totalPaginasRadicadosLineasProducion: 0,
        cantidadRadicadosLineasProducion: 0,
      };
  },
  methods: {
    chunkArray(array, size) {
      const chunkedArr = [];
      for (let i = 0; i < array.length; i += size) {
          chunkedArr.push(array.slice(i, i + size));
      }
      return chunkedArr;
    },
    ObtenerInformacionContratosPorLineaProduccion() {
      vue_global.ajax_peticion("ObtenerInformacionContratosPorLineaProduccion", null, [
          (respuesta) => {
              this.radicadosLineasProducion = respuesta.radicadosLineasProducion;
              this.radicadosLineasProducion = this.chunkArray(respuesta.radicadosLineasProducion, 10);
              this.cantidadRadicadosLineasProducion = respuesta.radicadosLineasProducion.length;
              this.totalPaginasRadicadosLineasProducion = this.radicadosLineasProducion.length;
          }
      ]);
    },

    // funcion para cambiar de pagina
    cambiarPagina(tipoCambio) {
      switch (tipoCambio) {
          case 'primera':
              this.paginaActualRadicadosLineasProducion = 0;
              break;
          case 'anterior':
              if (this.paginaActualRadicadosLineasProducion > 0) {
                  this.paginaActualRadicadosLineasProducion--;
              }
              break;
          case 'siguiente':
              if (this.paginaActualRadicadosLineasProducion < this.totalPaginasRadicadosLineasProducion - 1) {
                  this.paginaActualRadicadosLineasProducion++;
              }
              break;
          case 'ultima':
              this.paginaActualRadicadosLineasProducion = this.totalPaginasRadicadosLineasProducion - 1;
              break;
          default:
              break;
      }
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },  

    obtenerM2(detalles, linea) {
        const detalle = detalles.find((d) => d.linea === linea);
        return detalle ? detalle.m2.toFixed(2) : '0.00';
    },
    obtenerCantidad(detalles, linea) {
        const detalle = detalles.find((d) => d.linea === linea);
        return detalle ? detalle.cantidad : '0';
    },

    calcularTotalM2Linea(linea) {
      let total = 0;
      this.radicadosLineasProducion.forEach((orden) => {
        orden.forEach((orden) => {
          const detalle = orden.detalles.find((d) => d.linea === linea);
            if (detalle) {
              total += parseFloat(detalle.m2);
            }
        });
      });
      return total.toFixed(2);
    },

    calcularTotalCantLinea(linea) {
      let total = 0;
      this.radicadosLineasProducion.forEach((orden) => {
        orden.forEach((orden) => {
          const detalle = orden.detalles.find((d) => d.linea === linea);
          if (detalle) {
              total += parseInt(detalle.cantidad);
          }
        });
      });
      return total;
    },

    calcularTotalM2() {
      let total = 0;
      this.radicadosLineasProducion.forEach((orden) => {
        orden.forEach((orden) => {
          total += orden.total_area;
        });
      });
      return total.toFixed(2);
    },

    calcularTotalCant() {
      let total = 0;
      this.radicadosLineasProducion.forEach((orden) => {
        orden.forEach((orden) => {
          total += orden.total_cant;
        });
      });
      return total;
    },

    exportar() {
      console.log('Exportar Ordenes Producción Radicados');
      
      let fileName = "obras_lineas_produccion";
  
      // Aplanar el array de this.ordenesProduccion para consolidar todas las órdenes
      const todasLasOrdenes = this.radicadosLineasProducion.flatMap(pagina => pagina); // Aplanar las páginas
  
      // Filtrar los datos para incluir solo las columnas necesarias
      const datosFiltrados = todasLasOrdenes.map((item) => ({
        "CODIGO": item.codigo_obra,
        "OBRA": item.obra,
        "L0 M2": this.obtenerM2(item.detalles, 'L0'),
        "L0 CANT": this.obtenerCantidad(item.detalles, 'L0'),
        "L1 M2": this.obtenerM2(item.detalles, 'L1'),
        "L1 CANT": this.obtenerCantidad(item.detalles, 'L1'),
        "L2 M2": this.obtenerM2(item.detalles, 'L2'),
        "L2 CANT": this.obtenerCantidad(item.detalles, 'L2'),
        "L3 M2": this.obtenerM2(item.detalles, 'L3'),
        "L3 CANT": this.obtenerCantidad(item.detalles, 'L3'),
        "L4 M2": this.obtenerM2(item.detalles, 'L4'),
        "L4 CANT": this.obtenerCantidad(item.detalles, 'L4'),
        "L5 M2": this.obtenerM2(item.detalles, 'L5'),
        "L5 CANT": this.obtenerCantidad(item.detalles, 'L5'),
        "L6 M2": this.obtenerM2(item.detalles, 'L6'),
        "L6 CANT": this.obtenerCantidad(item.detalles, 'L6'),
        "TOTAL M2": item.total_area,
        "TOTAL CANT": item.total_cant,
      }));
  
      // Crear un libro de trabajo
      const workbook = XLSX.utils.book_new();
  
      // Convertir los datos filtrados a una hoja de cálculo
      const worksheet = XLSX.utils.json_to_sheet(datosFiltrados);
  
      // Agregar la hoja al libro de trabajo
      XLSX.utils.book_append_sheet(workbook, worksheet, "Lineas Produccion");
  
      // Descargar el archivo Excel
      XLSX.writeFile(workbook, `${fileName}.xlsx`);
  }

  },
  computed: {

  },
  props: [
    
  ],
  mounted() {
    this.ObtenerInformacionContratosPorLineaProduccion();
  },
  template: /* vue-html */`
  <div>
    <div id="navegacion-reportes-ordenes-pc" class="card mb-1">
      <div class="row">
        <div class="col-6">
          <ul class="nav nav-tabs nav-tabs-custom nav-success" role="tablist">
            <li class="nav-item" role="presentation">
              <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                Contratos
              </a>
            </li>
          </ul>
        </div>
        <div class="col-6 text-end pt-2 px-4">
          <div class="btn-group shadow mx-2">
            <button type="button" class="btn btn-success" @click="exportar()">
              <i class="ri ri-file-excel-2-line"></i> &nbsp;  Exportar
            </button>

          </div>
        </div>
      </div>
    </div>
    <div id="card-ordenes-produccion-pc" class="card" style="padding: 0px;">
      <div class="table-responsive" style="overflow-x: auto; overflow-y: auto;">
        <div id="tabla-ordenes-produccion" class="row mb-3 mt-0" style="min-width: 2000px; white-space: nowrap;">
          <div class="row border-bottom mx-3 px-0" style="position: sticky; top: 0; background: white; z-index: 1; border-bottom: 2px solid #dee2e6;">
            <div class="col-1 mt-0 pt-2 d-flex align-items-center border-end" style="left: 0;">
              <h6>Contrato</h6>
            </div>
            <div v-for="(linea, index) in ['Linea 0', 'Linea 1', 'Linea 2', 'Linea 3', 'Linea 4', 'Linea 5', 'Linea 6']" :key="linea" class="col-1 mt-0 pb-0 pt-2 align-items-center border-end" :class="{ 'bg-light': index == 0 || index == 2 || index == 4 || index == 6}">
              <div class="row">
                <div class="col-12 align-items-center justify-content-center">
                  <h6 class="text-center" v-text="linea"></h6>
                </div> 
              </div>
              <div class="row">
                <div class="col-6 px-1 border-end">
                  <h6 class="text-center">M2</h6>
                </div>
                <div class="col-6">
                  <h6 class="text-center">CANT</h6>
                </div>
              </div>
            </div>
            <div class="col-1 mt-0 pb-0 pt-2 align-items-center border-end">
              <div class="row">
                <div class="col-12 align-items-center justify-content-center">
                  <h6 class="text-center">Totales</h6>
                </div>
              </div>
              <div class="row">
                <div class="col-6 px-1 border-end">
                  <h6 class="text-center">M2</h6>
                </div>
                <div class="col-6">
                  <h6 class="text-center">CANT</h6>
                </div>
              </div>
            </div>
          </div>
          <div v-for="orden in radicadosLineasProducion[paginaActualRadicadosLineasProducion]" :key="orden.consecutivo_radicado" class="row border-bottom card-radicado mx-3 px-0">
            <div class="col-1 py-2 px-2 border-end" style="left: 0;">
              <div>
                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" v-text="orden.codigo_obra"></h5>
                <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="orden.obra"></p>
              </div>
            </div>
            <div v-for="(linea, index) in ['L0', 'L1', 'L2', 'L3', 'L4', 'L5', 'L6']" :key="linea" class="col-1 align-items-center py-2 px-1 border-end" :class="{ 'bg-light': index == 0 || index == 2 || index == 4 || index == 6}">
              <div class="row">
                <div class="col-6 border-end">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="obtenerM2(orden.detalles, linea)"></p>
                </div>
                <div class="col-6">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="obtenerCantidad(orden.detalles, linea)"></p>
                </div>
              </div>
            </div>
            <div class="col-1 align-items-center py-2 px-1 border-end">
              <div class="row">
                <div class="col-6 border-end">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="formatear_numeros(orden.total_area)"></p>
                </div>
                <div class="col-6">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="formatear_numeros(orden.total_cant)"></p>
                </div>
              </div>
            </div>
          </div>

          <div class="row border-bottom card-radicado mx-3 px-0 bg-light">
            <div class="col-1 border-end pt-3" style="left: 0;">
              <h5 class="fs-13 text-truncate mb-0 text-center">Totales</h5>
            </div>
            <div v-for="(linea, index) in ['L0', 'L1', 'L2', 'L3', 'L4', 'L5', 'L6']" class="col-1 align-items-center py-2 px-1 border-end">
              <div class="row">
                <div class="col-6 border-end">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalM2Linea(linea))"></p>
                </div>
                <div class="col-6">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalCantLinea(linea))"></p>
                </div>
              </div>
            </div>
            <div class="col-1 align-items-center py-2 px-1 border-end bg-light">
              <div class="row">
                <div class="col-6 border-end">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalM2())"></p>
                </div>
                <div class="col-6">
                  <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalCant())"></p>
                </div>
              </div>
            </div>
          </div>







          
        </div>
      </div>
      <div class="card-footer">
        <div class="align-items-center justify-content-between row text-center text-sm-start">
          <div class="col-sm d-flex">
            <div class="text-muted"> Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidadRadicadosLineasProducion">25</span> Resultados </div>
          </div>
          <div class="col-sm-auto  mt-3 mt-sm-0">
            <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion != 0">
                <a href="#!" class="page-link" @click="cambiarPagina('primera')">
                  <i class="bx bxs-chevrons-left"></i>
                </a>
              </li>
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion != 0">
                <a href="#!" class="page-link" @click="cambiarPagina('anterior')">
                  <i class="bx bxs-chevron-left"></i>
                </a>
              </li>
              <li class="page-item active">
                <a href="#!" class="page-link" v-text="paginaActualRadicadosLineasProducion + 1"></a>
              </li>
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion < totalPaginasRadicadosLineasProducion - 1">
                <a href="#!" class="page-link" @click="cambiarPagina('siguiente')">
                  <i class=" bx bxs-chevron-right"></i>
                </a>
              </li>
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion < totalPaginasRadicadosLineasProducion - 1">
                <a href="#!" class="page-link" @click="cambiarPagina('ultima')">
                  <i class=" bx bxs-chevrons-right"></i>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
`,
});