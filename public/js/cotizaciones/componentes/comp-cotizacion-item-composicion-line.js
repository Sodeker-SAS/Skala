Vue.component("comp-cotizacion-item-composicion-line", {
  name: "comp-cotizacion-item-composicion-line",
  data: function () {
    return {
      registro: {
        id: this.detalle.id,
        tipoArticulo: "",
        idArticulo: 0,
        descripcionArticulo: "",
        idTipologia: 0,
        descripcionTipologia: "",
        cantidad: null,
        largo: null,
        alto: null,
        unitario: null,  // M2 / ML unitario
        total: null, // M2 / ML total
        idUnidadMedida: null,
        descripcionUnidadMedida: "",
        valorUnitario: null,
        valorTotal: null,
        notas: "",
      },

      fueraDeRango: false,

      tipologias: [],
      total: 0,

      sistemasTodos: [],
      sistemasLocal:[],
      sistemasCategorias: [],

      articulos: [],

      mostrarFiltroCategoria: false,

      // Para habilitar los inputs en la tabla
      habilitarLargo: false,
      habilitarAlto: false,

    };
  },

  methods: {

    initInputs() {
      const rowEl = this.$el;                          // <tr> de este componente
      const id    = this.detalle.id;
      const editableSelector = `td.editable-${id}`;    // ej. "td.editable-123"
      const numericSelector  = `td.numeric-${id}`;     // ej. "td.numeric-123"
  
      let activeTd = null;
      let origText = '';
  
      // 1) Agrega listener SOLO a los tds de esta fila
      Array.from(rowEl.querySelectorAll(editableSelector)).forEach(td => {
        td.addEventListener('click', e => {
          e.stopPropagation();
          if (activeTd) commitEdit();
          startEdit(td);
        });
      });
  
      // 2) Si clicas fuera de un input flotante, confirma la edición
      document.addEventListener('click', e => {
        if (activeTd && !e.target.classList.contains('floating-input')) {
          commitEdit();
        }
      });
  
      function startEdit(td) {
        activeTd = td;
        origText  = td.textContent.trim();
        td.classList.add('editing');
  
        const rect = td.getBoundingClientRect();
        const input = document.createElement('input');
  
        // 2.a) Si la celda tiene clase "numeric-<id>", forzar número
        if (td.classList.contains(`numeric-${id}`)) {
          input.type = 'number';
          input.inputMode = 'numeric';
          input.addEventListener('keypress', ev => {
            const char = String.fromCharCode(ev.which);
            if (!/[0-9]/.test(char)) ev.preventDefault();
          });
          input.addEventListener('paste', ev => {
            const paste = (ev.clipboardData || window.clipboardData).getData('text');
            if (!/^[0-9]*$/.test(paste)) ev.preventDefault();
          });
        } else {
          input.type = 'text';
        }
  
        input.value     = origText;
        input.className = 'floating-input';
  
        // Posicionar el input sobre la celda
        input.style.position  = 'absolute';
        input.style.top       = (window.scrollY + rect.top) + 'px';
        input.style.left      = (window.scrollX + rect.left) + 'px';
        input.style.width     = rect.width + 'px';
        input.style.height    = rect.height + 'px';
        input.style.boxSizing = 'border-box';
  
        document.body.appendChild(input);
        input.focus();
  
        // 2.b) Al perder foco o presionar tecla, confirmamos o cancelamos
        input.addEventListener('blur', commitEdit);
        input.addEventListener('keydown', ev => {
          if (ev.key === 'Enter')   commitEdit();
          if (ev.key === 'Escape')  cancelEdit();
          if (ev.key === 'Tab') {
            ev.preventDefault();
            commitEdit();
            // Opcional: podrías mover el foco al siguiente td de esta fila:
            // const tds = Array.from(rowEl.querySelectorAll(editableSelector));
            // const idx = tds.indexOf(activeTd);
            // const next = tds[idx+1] || tds[0];
            // startEdit(next);
          }
        });
      }
  
      function commitEdit() {
        if (!activeTd) return;
        const input    = document.querySelector('.floating-input');
        const newValue = input.value.trim();
        activeTd.textContent = newValue !== '' ? newValue : origText;
        cleanup();
  
        // 3) Cada vez que confirmo, actualizo el registro de esta fila
        rowEl.__vue__.extraerEdicionPorId();
        // (rowEl.__vue__ es la instancia de este componente)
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
  
      // 4) Dropdowns .priority-cell (idéntico):
      Array.from(rowEl.querySelectorAll('td.priority-cell')).forEach(td => {
        const dd    = td.querySelector('.priority-dropdown');
        const inp   = dd.querySelector('input');
        const items = dd.querySelectorAll('li');
  
        td.addEventListener('click', e => {
          e.stopPropagation();
          rowEl.querySelectorAll('.priority-dropdown.show').forEach(d => d.classList.remove('show'));
          dd.classList.toggle('show');
          inp.value = '';
          filterItems('');
          inp.focus();
        });
  
        inp.addEventListener('input', () => filterItems(inp.value));
  
        function filterItems(text) {
          const q = text.trim().toLowerCase();
          items.forEach(li => {
            const lbl = li.querySelector('.label').textContent.toLowerCase();
            li.classList.toggle('hidden', !lbl.includes(q));
          });
        }
  
        items.forEach(li => li.addEventListener('click', () => {
          td.firstChild.textContent = li.dataset.value;
          dd.classList.remove('show');
          // Si quieres actualizar el registro tras elegir:
          rowEl.__vue__.extraerEdicionPorId();
        }));
      });
  
      document.addEventListener('click', e => {
        if (!e.target.closest('td.priority-cell')) {
          rowEl.querySelectorAll('td.priority-cell .priority-dropdown.show')
            .forEach(dd => dd.classList.remove('show'));
        }
      });
    },

    clearEdits() {
      // 1) Quita floating-inputs que queden
      document.querySelectorAll('.floating-input')
              .forEach(inp => inp.remove());
  
      // 2) Quita estado editing
      this.$el.querySelectorAll('td.editing')
              .forEach(td => td.classList.remove('editing'));
  
      // 3) Vacía todas las celdas editables de esta fila
      const id = this.detalle.id;
      this.$el.querySelectorAll(`td.editable-${id}, td.numeric-${id}`)
              .forEach(td => td.textContent = '');
    },

    SeleccionarArticulo(id) {
      
      this.clearEdits();

      this.registro.idArticulo = id;
      this.registro.descripcionArticulo = this.articulos.find(s => s.id_articulo == id).descripcion;
      this.registro.idUnidadMedida = this.articulos.find(s => s.id_articulo == id).id_unidad_medida;
      this.registro.descripcionUnidadMedida = this.articulos.find(s => s.id_articulo == id).unidad_medida;

      this.registro.idTipologia = 0;
      this.registro.descripcionTipologia = "";
      
      this.registro.cantidad = null;
      this.registro.largo = null;
      this.registro.alto = null;
      
      this.registro.unitario = null;
      this.registro.total = null;
      this.registro.valorUnitario = null;
      this.registro.valorTotal = null;
      this.registro.notas = "";
      this.fueraDeRango = false;

      const idUnidadMedida = Number(this.registro.idUnidadMedida);

      const OPCIONES_HABILITAR_LARGO = [17, 9]; // 17: ML (metros lineales), 9: M2 (metros cuadrados)
      const OPCIONES_HABILITAR_ALTO = [9]; // 9: M2 (metros cuadrados)

      this.habilitarLargo = OPCIONES_HABILITAR_LARGO.includes(idUnidadMedida);
      this.habilitarAlto = OPCIONES_HABILITAR_ALTO.includes(idUnidadMedida);

      
      $("#modal-articulo-" + this.registro.id).modal("hide");
      

      if (this.registro.tipoArticulo == 'ventaneria') {
        this.ListarTipologiasPorSistema(id);
        $("#modal-tipologia-" + this.registro.id).modal("show");
      }
    },

    ListarTipologiasPorSistema(idSistema) {
      console.log("ListarTipologiasPorSistema", idSistema);
      
      this.tipologias = [];

      const registro = {
        idSistema: idSistema,
      }
      vue_global.ajax_peticion("ListarTipologiasPorSistema", registro, [
        (respuesta) => {
          if (respuesta.status === "success") {
            this.tipologias = respuesta.tipologias;
          }
        }
      ])
    },

    SeleccionarTipologia(id) {
      this.registro.idTipologia = id;
      this.registro.descripcionTipologia = this.tipologias.find(t => t.id === id).descripcion;
      this.extraerEdicionPorId();

      $("#modal-tipologia-" + this.registro.id).modal("hide");
    },

    extraerEdicionPorId() {
      const id = this.detalle.id;
  
      const cantidadTd   = document.getElementById(`td-cantidad-${id}`);
      const largoTd      = document.getElementById(`td-largo-${id}`);
      const altoTd       = document.getElementById(`td-alto-${id}`);
      const unitarioTd   = document.getElementById(`td-area-unit-${id}`);
      const totalTd  = document.getElementById(`td-area-total-${id}`);
      const valorTotalTd = document.getElementById(`td-valor-total-${id}`);
      const notasTd      = document.getElementById(`td-notas-${id}`);
  
      const cantidad   = cantidadTd   ?.textContent.trim() || "";
      const largo      = largoTd      ?.textContent.trim() || "";
      const alto       = altoTd       ?.textContent.trim() || "";
      const unitario   = unitarioTd   ?.textContent.trim() || "";
      const total  = totalTd  ?.textContent.trim() || "";
      const valorTotal = valorTotalTd 
                          ? valorTotalTd.textContent.replace(/\s*\$\s*/, "").trim() 
                          : "";
      const notas      = notasTd      ?.textContent.trim() || "";
  
      this.registro.cantidad   = cantidad   ? parseFloat(cantidad) : null;
      this.registro.largo      = largo      ? parseFloat(largo)    : null;
      this.registro.alto       = alto       ? parseFloat(alto)     : null;
      this.registro.unitario   = unitario   ? parseFloat(unitario) : null;
      this.registro.total  = total  ? parseFloat(total): null;
      this.registro.notas      = notas || "";
    },

    CalcularValorTotalCotizacionLine() {

      const registro = {
        idSistema: this.registro.idArticulo || 0,
        idTipologia: this.registro.idTipologia || 0,
        cantidad: this.registro.cantidad || 0,
        largo: this.registro.largo || 0,
        alto: this.registro.alto || 0,
      };

      vue_global.ajax_peticion("CalcularValorTotalCotizacionLine", registro, [
        (respuesta) => {
          if (respuesta.status === "success") {
            this.registro.valorUnitario = respuesta.precio_unitario;
            this.registro.valorTotal = respuesta.valor_total;
            this.fueraDeRango = respuesta.fuera_de_rango;
          } else {
            this.registro.valorUnitario = 0;
            this.registro.valorTotal = 0;
          }

          this.$nextTick(() => {
            this.$emit('sumar-total', this.registro.valorTotal);
          })
        }
      ]);

    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    AbrirModalArticulo() {
      $("#modal-articulo-" + this.registro.id).modal("show");

      this.$emit("buscar-articulo-ventaneria");
    },

    AbrirModalTipologia() {
      $("#modal-tipologia-" + this.registro.id).modal("show");
      this.ListarTipologiasPorSistema(this.registro.idArticulo);
    },

    ListarCategoriasArticulo() {
      vue_global.ajax_peticion("ListarCategoriasArticulo", null, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.sistemasLocal = respuesta.sistemas || [];
            this.sistemasTodos = respuesta.sistemas || [];
            this.sistemasCategorias = respuesta.sistemas_categorias || [];
          }
        }
      ])
    },

    SeleccionarTipoArticulo(tipo) {

      $(".btn-tipo-articulo").removeClass("active");
      $("#btn-tipo-categoria-" + tipo + "-" + this.registro.id).addClass("active");
      this.ListarArticulosPorTipo(tipo);
    },

    ListarArticulosPorTipo(tipo) {
      this.articulos = [];
      
      const registro = {
        tipoArticulo: tipo,
      };

      vue_global.ajax_peticion("ListarArticulosPorTipo", registro, [
        (respuesta) => {
          if (respuesta.status === "success") {
            this.articulos = respuesta.articulos || [];
            this.$nextTick(() => {
              $('[data-bs-toggle="tooltip"]').tooltip();
            });

            this.registro.tipoArticulo = tipo;
          }
        }
      ])

    },

    VentaneriaActiva() {

      // Obtiene todos los componentes hijos del mismo padre
      const compCotizacionItemComposicionLine = this.$parent.$children;

      // Devuelve true si alguno tiene tipoArticulo == ventaneria
      return compCotizacionItemComposicionLine.some(cmp => cmp.registro.tipoArticulo === "ventaneria");
    }


  },

  computed: {
    
    calcularUnitario() {
      const cantidad = this.registro.cantidad || 0;
      const largo = this.registro.largo || 0;
      const alto = this.registro.alto || 0;
      
      if (cantidad <= 0 || largo <= 0 || alto <= 0) return 0;
      
      return Number(((largo * alto) / 1000000).toFixed(2));
    },

    calcularTotal() {
      const cantidad = this.registro.cantidad || 0;
      const unitario = this.calcularUnitario || 0;

      if (cantidad <= 0 || unitario <= 0) return 0;

      this.total =  Number((cantidad * unitario).toFixed(2));

      return Number((cantidad * unitario).toFixed(2));

    },
  },

  watch: {
    'registro.idSistema'(nuevo) {
      this.CalcularValorTotalCotizacionLine();
      this.$emit('calcular-valores-item');
    },
    'registro.idTipologia'(nuevo) {
      this.CalcularValorTotalCotizacionLine();
      this.$emit('calcular-valores-item');
    },
    'registro.cantidad'(nuevo) {
      this.CalcularValorTotalCotizacionLine();
      this.$emit('calcular-valores-item');
    },
    'registro.largo'(nuevo) {
      this.CalcularValorTotalCotizacionLine();
      this.$emit('calcular-valores-item');
    },
    'registro.alto'(nuevo) {
      this.CalcularValorTotalCotizacionLine();
      this.$emit('calcular-valores-item');
    },

    'total'(nuevo) {
      this.$emit('calcular-valores-item');
      this.$emit('calcular-area-total-item');
    }

  },
  

  props: [
    "detalle",
    "ocultarVentaneriaButton"
  ],
  
  mounted() {
    this.initInputs();

    this.$nextTick(() => {
      $('[data-bs-toggle="tooltip"]').tooltip();
    });
  },
  template: /* vue-html */ `
    <tr :class="{'bg-danger bg-opacity-10' : fueraDeRango}">
      <td class="py-2" @click="AbrirModalArticulo()">
        {{ registro.descripcionArticulo }}
      </td>

      <td class="py-2" @click="AbrirModalTipologia()">
        {{registro.descripcionTipologia}}
      </td>

      <td 
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id"
        class="py-2" 
        :id="'td-cantidad-' + detalle.id"
      >
        {{ registro.cantidad }}
      </td>

      <td
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id" 
        class="py-2" 
        :id="'td-largo-' + detalle.id"
        v-show="habilitarLargo"
      >
        {{ registro.largo }}
      </td>

      <td
        class="py-2 bg-light" 
        v-show="!habilitarLargo"
      >
        {{ registro.largo }}
      </td>

      <td
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id" 
        class="py-2" 
        :id="'td-alto-' + detalle.id"
        v-show="habilitarAlto"
      >
        {{ registro.alto }}
      </td>

      <td
        class="py-2 bg-light" 
        v-show="!habilitarAlto"
      >
        {{ registro.alto }}
      </td>

      <td class="py-2" >
        {{ formatear_numeros(calcularTotal) }}
      </td>

      <td class="py-2" >
        {{ registro.descripcionUnidadMedida }}
      </td>

      <td class="py-2" >
        $ {{ formatear_numeros(registro.valorTotal) }}
      </td>

      <td
        :class="'editable-' + detalle.id" 
        class="py-2" 
        :id="'td-notas-' + detalle.id"
      >
        {{ registro.notas }}
      </td>

      <td class="py-0">
        <div class="hstack gap-3 fs-15">
          <a href="javascript:void(0);" class="link-danger" v-show="fueraDeRango">
            <i class=" ri-alert-line" data-bs-toggle="tooltip" data-bs-placement="top" title="Las medidas estan por fuera del rango permitido"></i>
          </a>
          <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
          <a href="javascript:void(0);" class="link-primary"><i class="ri-delete-bin-5-line"></i></a>
        </div>
      </td>




      <div :id="'modal-articulo-' + registro.id" class="modal fade" tabindex="-1" :aria-labelledby="'modal-articulo-label-' + registro.id" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" :id="'modal-articulo-label-' + registro.id">Artículo</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">

              <h6 class="fs-14">Seleccione un tipo de artículo</h6>
              <div class="mb-2">
                <button 
                  :id="'btn-tipo-categoria-ventaneria-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1 btn-tipo-articulo"
                  @click="SeleccionarTipoArticulo('ventaneria')"
                  v-if="!ocultarVentaneriaButton || registro.tipoArticulo == 'ventaneria'"
                  >
                    Ventanería
                </button>

                <button 
                  :id="'btn-tipo-categoria-accesorio-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1 btn-tipo-articulo"
                  @click="SeleccionarTipoArticulo('accesorio')"
                  >
                    Accesorios
                </button>

                <button 
                  :id="'btn-tipo-categoria-perfil-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1 btn-tipo-articulo"
                  @click="SeleccionarTipoArticulo('perfil')"
                  >
                    Perfiles
                </button>

                <button 
                  :id="'btn-tipo-categoria-vidrio-' + registro.id"
                  type="button" 
                  class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2 ms-1 btn-tipo-articulo"
                  @click="SeleccionarTipoArticulo('vidrio')"
                  >
                    Vidrios / paneles
                </button>
              </div>

              <h6 class="fs-14 mt-3">Seleccione un artículo</h6>
              <div class="search-box">
                <input type="text" class="form-control search" placeholder="Buscar artículo...">
                <i class="ri-search-line search-icon"></i>
              </div>

              <!-- Contenedor scrollable: fijo máximo 300px de alto -->
              <div 
                class="mt-3 pt-2" 
                style="max-height: 300px; overflow-y: auto; overflow-x: hidden;"
              >
                <div 
                  class="d-flex pb-2 p-2 border-top hover-categoria" 
                  data-bs-toggle="tooltip" data-bs-placement="top" :title="articulo.descripcion"

                  v-for="(articulo, index) in articulos"
                  @click="SeleccionarArticulo(articulo.id_articulo)"
                  v-if="articulos.length > 0"
                >
                  <div class="flex-grow-1" style="min-width: 0;">
                    <p class="fs-14 mb-0" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                      <i class="mdi mdi-circle align-middle text-light me-2"></i>
                      {{ articulo.descripcion }}
                    </p>
                  </div>
                  <div class="flex-shrink-0">
                    <p class="mb-0">
                      <i class="ri ri-arrow-right-s-line fs-16"></i>
                    </p>
                  </div>
                </div>

                <div class="d-flex flex-column justify-content-center align-items-center w-100 h-100">
                  <h6 class="mt-2 text-center">Cargando...</h6>
                </div>


              </div>
              <!-- Fin contenedor scrollable -->

            </div>
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->


      <div :id="'modal-tipologia-' + registro.id" class="modal fade" tabindex="-1" :aria-labelledby="'modal-tipologia-label-' + registro.id" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" :id="'modal-tipologia-label-' + registro.id">Tipología</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <div class="modal-body">
              <div>
                <h6 class="fs-14 mb-3">
                  Seleccione tipología de {{ registro.descripcionSistema }}
                </h6>
                <div 
                  class="d-flex pb-2 p-2 border-top hover-categoria"
                  v-for="tipologia in tipologias"
                  @click="SeleccionarTipologia(tipologia.id)"
                >
                  <div class="flex-grow-1">
                    <p class="text-truncate fs-14 mb-0"><i class="mdi mdi-circle align-middle text-light me-2"></i>{{ tipologia.descripcion }}</p>
                  </div>
                  <div class="flex-shrink-0">
                    <p class="mb-0">
                      <i class="ri ri-arrow-right-s-line fs-16"></i>
                    </p>
                  </div>
                </div>
              </div>

            </div>
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->

      
    </tr>

  `,
});
