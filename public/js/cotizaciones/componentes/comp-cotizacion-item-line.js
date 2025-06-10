Vue.component("comp-cotizacion-item-line", {
  name: "comp-cotizacion-item-line",
  data: function () {
    return {
      registro: {
        id: this.detalle.id,
        idSistema: 0,
        descripcionSistema: "",
        idTipologia: 0,
        descripcionTipologia: "",
        cantidad: null,
        largo: null,
        alto: null,
        areaUnit: null,
        areaTotal: null,
        idUnidad: null,
        valorUnitario: null,
        valorTotal: null,
        notas: "",
      },

      tipologias: [],

      areaTotal: 0,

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

    SeleccionarSistema(id) {
      this.registro.idSistema = id;
      this.registro.descripcionSistema = this.sistemas.find(s => s.id === id).descripcion;
      this.ListarTipologiasPorSistema(id);
    },

    ListarTipologiasPorSistema(idSistema) {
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
    },

    extraerEdicionPorId() {
      const id = this.detalle.id;
  
      const cantidadTd   = document.getElementById(`td-cantidad-${id}`);
      const largoTd      = document.getElementById(`td-largo-${id}`);
      const altoTd       = document.getElementById(`td-alto-${id}`);
      const areaUnitTd   = document.getElementById(`td-area-unit-${id}`);
      const areaTotalTd  = document.getElementById(`td-area-total-${id}`);
      const valorTotalTd = document.getElementById(`td-valor-total-${id}`);
      const notasTd      = document.getElementById(`td-notas-${id}`);
  
      const cantidad   = cantidadTd   ?.textContent.trim() || "";
      const largo      = largoTd      ?.textContent.trim() || "";
      const alto       = altoTd       ?.textContent.trim() || "";
      const areaUnit   = areaUnitTd   ?.textContent.trim() || "";
      const areaTotal  = areaTotalTd  ?.textContent.trim() || "";
      const valorTotal = valorTotalTd 
                          ? valorTotalTd.textContent.replace(/\s*\$\s*/, "").trim() 
                          : "";
      const notas      = notasTd      ?.textContent.trim() || "";
  
      this.registro.cantidad   = cantidad   ? parseFloat(cantidad) : null;
      this.registro.largo      = largo      ? parseFloat(largo)    : null;
      this.registro.alto       = alto       ? parseFloat(alto)     : null;
      this.registro.areaUnit   = areaUnit   ? parseFloat(areaUnit) : null;
      this.registro.areaTotal  = areaTotal  ? parseFloat(areaTotal): null;
      this.registro.notas      = notas || "";
    },

    CalcularValorTotalCotizacionLine() {

      const registro = {
        idSistema: this.registro.idSistema || 0,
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
          } else {
            this.registro.valorUnitario = 0;
            this.registro.valorTotal = 0;
          }
        }
      ])
    },

    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    }




  },

  computed: {
    
    calcularAreaUnit() {
      const cantidad = this.registro.cantidad || 0;
      const largo = this.registro.largo || 0;
      const alto = this.registro.alto || 0;
      
      if (cantidad <= 0 || largo <= 0 || alto <= 0) return 0;
      
      return Number(((largo * alto) / 1000000).toFixed(2));
    },

    calcularAreaTotal() {
      const cantidad = this.registro.cantidad || 0;
      const areaUnit = this.calcularAreaUnit || 0;

      if (cantidad <= 0 || areaUnit <= 0) return 0;

      this.areaTotal =  Number((cantidad * areaUnit).toFixed(2));

      return Number((cantidad * areaUnit).toFixed(2));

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

    'areaTotal'(nuevo) {
      this.$emit('calcular-valores-item');
      this.$emit('calcular-area-total-item');
    }

  },
  

  props: [
    "detalle", 
    "sistemas"
  ],
  
  mounted() {
    this.initInputs();
  },
  template: /* vue-html */ `
    <tr>
      <!-- <button type="button" class="btn btn-primary " data-bs-toggle="modal" data-bs-target="#myModal">Standard Modal</button> -->
        <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel">Artículo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
              </div>
              <div class="modal-body">
                <h6 class="fs-14">
                    Seleccione una categoría
                </h6>
                
                <!-- 
                <p class="text-muted">One morning, when Gregor Samsa woke from troubled dreams, he found himself transformed in his bed into a horrible vermin. He lay on his armour-like back, and if he lifted his head a little he could see his brown belly, slightly domed and divided by arches into stiff sections.</p>
                <p class="text-muted">The bedding was hardly able to cover it and seemed ready to slide off any moment. His many legs, pitifully thin compared with the size of the rest of him, waved about helplessly as he looked. "What's happened to me?" he thought.</p>
                <p class="text-muted">It wasn't a dream. His room, a proper human room although a little too small, lay peacefully between its four familiar walls.</p>
                -->
                <!-- Rounded Buttons -->
                <div class="">
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Ventanas</button>
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Fachadas</button>
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Puertas</button>
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Accesorios</button>
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Vidrios</button>
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Perfiles</button>
                  <button type="button" class="btn btn-sm rounded-pill btn-outline-primary waves-effect waves-light mb-2">Paneles</button>
                </div>

                <h6 class="fs-14 mt-3">
                  Seleccione un artículo
                </h6>

                <div class="mt-3 pt-2">
                  <div class="d-flex mb-2 p-2 border-top" v-for="(sistema, index) in sistemas">
                      <div class="flex-grow-1">
                          <p class="text-truncate fs-14 mb-0"><i class="mdi mdi-circle align-middle text-light me-2"></i>{{ sistema.descripcion }} </p>
                      </div>
                      <div class="flex-shrink-0">
                          <p class="mb-0">
                            <i class="ri ri-arrow-right-s-line fs-16"></i>
                          </p>
                      </div>
                  </div>
              </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary ">Save Changes</button>
              </div>

            </div><!-- /.modal-content -->
          </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->
      <td data-bs-toggle="modal" data-bs-target="#myModal">{{registro.descripcionSistema}}
        <!-- <div class="priority-dropdown">
          <input type="text" placeholder="Buscar una opción…" />
          <div class="header">Selecciona una categoría</div>
          <div class="header" style="
            display: flex;
            flex-wrap: wrap;
            gap: 4px;            /* espacio entre badges */
            max-width: 100%;     /* no salga del ancho del dropdown */
            overflow: hidden;     /* oculta lo que sobre si quieres */
            padding: 6px 8px;">
            <span class="badge rounded-pill border border-primary text-primary">Ventaneria</span>
            <span class="badge rounded-pill border border-primary text-primary">Accesorios</span>
            <span class="badge rounded-pill border border-primary text-primary">Vidrios</span>
            <span class="badge rounded-pill border border-primary text-primary">Puertas</span>
            <span class="badge rounded-pill border border-primary text-primary">Fachadas</span>
            <span class="badge rounded-pill border border-primary text-primary">Perfiles</span>
          </div>

          <div class="header">Selecciona una opción</div>
          <ul>
            <li :data-value="sistema.descripcion" v-for="(sistema, index) in sistemas" @click="SeleccionarSistema(sistema.id)">
              <span class="label">{{ sistema.descripcion }}</span>
            </li>
          </ul>
        </div> -->
      </td>

      <td class="priority-cell">{{registro.descripcionTipologia}}
        <div class="priority-dropdown">
          <input type="text" placeholder="Buscar una opción…" />
          <div class="header">Selecciona una opción</div>
          <ul>
            <li :data-value="tipologia.descripcion" v-for="(tipologia, index) in tipologias" @click="SeleccionarTipologia(tipologia.id)">
              <span class="label">{{ tipologia.descripcion }}</span>
            </li>
          </ul>
        </div>
      </td>

      <td 
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id" 
        :id="'td-cantidad-' + detalle.id"
      >
        {{ registro.cantidad }}
      </td>

      <td
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id" 
        :id="'td-largo-' + detalle.id"
      >
        {{ registro.largo }}
      </td>

      <td
        :class="'editable-' + detalle.id + ' numeric-' + detalle.id" 
        :id="'td-alto-' + detalle.id"
      >
        {{ registro.alto }}
      </td>

      <td>
        {{ calcularAreaTotal }}
      </td>

      <td>
        <!-- {{ calcularAreaTotal }} -->
        UND
      </td>

      <td
      >
        $ {{ formatear_numeros(registro.valorTotal) }}
      </td>

      <td
        :class="'editable-' + detalle.id" 
        :id="'td-notas-' + detalle.id"
      >
        {{ registro.notas }}
      </td>

      <td class="py-0">
        <div class="hstack gap-3 fs-15">
          <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
          <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
        </div>
      </td>
    </tr>

  `,
});
