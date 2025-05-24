Vue.component("comp-cotizacion-items", {
  name: "comp-cotizacion-items",
  data: function () {
    return {
      items: [
        {
          item: '01',
          ref: 'PV29 - Piso 2',
          largo: '35.300',
          alto: '1.000',
          cantidad: '1',
          area: '35,3',
          valor_unit: '1,00',
          valor_total: '29.879.720,30',
          ubicacion: 'PV29 (PISO 2)',
          serie: 'TUBO+U,VITRINAS,VARIOS',
          tipo: 'info',
          detalles: [
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
            
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
  
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
  
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
          ]
        },
        {
          item: '02',
          ref: 'PV29 - Piso 2',
          largo: '35.300',
          alto: '1.000',
          cantidad: '1',
          area: '35,3',
          valor_unit: '1,00',
          valor_total: '29.879.720,30',
          ubicacion: 'PV29 (PISO 2)',
          serie: 'TUBO+U,VITRINAS,VARIOS',
          tipo: 'warning',
          detalles: [
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
            {
              articulo: 'VENTANA TORINO',
              tipologia: 'OX',
              cantidad: '99',
              largo: '1.000',
              ancho: '1.000',
              m2unitario: '1,00',
              unidad: 'UND',
              valor_total: '1.000,00',
              notas: 'Notas',
            },
          ]
        },
  
      ]
    };
  },
  methods: {
    initInputs() {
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
          document.querySelectorAll('td.priority-cell .priority-dropdown.show').forEach(dd => dd.classList.remove('show'));
        }
      });

    },
  },
  computed: {},
  props: [],
  mounted() {
    this.initInputs();
    Vue.component('draggable', window['vuedraggable'])
  },
  template: /* vue-html */ `
    <div>
      <div class="card mb-2">
        <div class="card-header py-2">
          <div class="d-flex align-items-center">
            <i class="ri ri-stack-line fs-16 text-primary me-2"></i>
            <h5 class="card-title mb-0">Items</h5>
            <button type="button" class="btn btn-sm btn-outline-success waves-effect waves-light ms-auto"> <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo</button>
          </div>
        </div>
        
      </div>

      <draggable v-model="items" handle=".drag-handle" class="list-unstyled">
        <div class="card mb-2" v-for="(item, index) in items">
          <div class="card-body p-2 ps-0" style="margin-inline: 0px !important;">
            <div class="accordion-item border-0">
              <h2 class="accordion-header d-flex" :id="'headingOne' + index">
                <!-- Use DIV instead of A, and give it the accordion-button class -->
                <i class="mdi mdi-drag fs-22 pt-3 text-muted drag-handle" style="cursor: grab;"></i>
                <div
                  class="accordion-button p-2 shadow-none collapsed"
                  role="button"
                  data-bs-toggle="collapse"
                  :data-bs-target="'#collapseOne' + index"
                  aria-expanded="false"
                  :aria-controls="'collapseOne' + index"
                >
                  <div class="row align-items-center g-3 w-100">
                    <div class="col-auto d-flex ps-0">
                      <div class="avatar-sm p-1 py-2 h-auto rounded-3 border" :class="'bg-soft-' + item.tipo + ' border-' + item.tipo ">
                        <div class="text-center">
                          <h5 class="mb-0" :class="'text-' + item.tipo">{{ item.item }}</h5>
                          <div  :class="'text-' + item.tipo">Item</div>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <div class="row">
                        <div class="col">
                          <h5 class="mt-0 mb-1 fs-12">
                            <span class="text-reset">Ref:</span>
                            <a href="#" class="text-muted fs-12 mb-0">{{ item.ref }}</a>
                          </h5>
                        </div>
                        <div class="col-4">
                          <h5 class="mt-0 mb-1 fs-12">
                            <span class="text-reset">Cant:</span>
                            <a href="#" class="text-muted fs-12 mb-0">{{ item.cantidad }}</a>
                          </h5>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col">
                          <div class="row">
                            <div class="col">
                              <h5 class="mt-0 mb-1 fs-12">
                                <span class="text-reset">L:</span>
                                <a href="#" class="text-muted fs-12 mb-0">{{ item.largo }}</a>
                              </h5>
                            </div>
                            <div class="col">
                              <h5 class="mt-0 mb-1 fs-12">
                                <span class="text-reset">H:</span>
                                <a href="#" class="text-muted fs-12 mb-0">{{ item.alto }}</a>
                              </h5>
                            </div>
                          </div>
                        </div>
                        <div class="col-4">
                          <h5 class="mt-0 mb-1 fs-12">
                            <span class="text-reset">Area:</span>
                            <a href="#" class="text-muted fs-12 mb-0">{{ item.area }}</a>
                          </h5>
                        </div>
                      </div>
                    </div>
                    <div class="col">
                      <h5 class="mt-0 mb-1 fs-12">
                        <span class="text-reset">Ubicación:</span>
                        <a href="#" class="text-muted fs-12 mb-0">{{ item.ubicacion }}</a>
                      </h5>
                      <h5 class="mt-0 mb-1 fs-12">
                        <span class="text-reset">Valor Unit:</span>
                        <a href="#" class="text-muted fs-12 mb-0">$ {{ item.valor_unit }}</a>
                      </h5>
                    </div>
                    <div class="col">
                      <h5 class="mt-0 mb-1 fs-12">
                        <span class="text-reset">Serie:</span>
                        <a href="#" class="text-muted fs-12 mb-0">{{ item.serie }}</a>
                      </h5>
                      <h5 class="mt-0 mb-1 fs-12">
                        <span class="text-reset">Valor total:</span>
                        <a href="#" class="text-muted fs-12 mb-0">$ {{ item.valor_total }}</a>
                      </h5>
                    </div>
                    <div class="col-auto px-4">
                      <i class="ri ri-arrow-down-s-line fs-18"></i>
                    </div>
                  </div>
                  <!-- === Fin de tu ROW personalizado === -->
                </div>
              </h2>
        
              <div
                :id="'collapseOne' + index "
                class="accordion-collapse collapse"
                :aria-labelledby="'headingOne' + index"
                data-bs-parent="#accordionExample"
              >
                <div class="accordion-body">
                  <div class="alert alert-light text-reset border rounded-2 m-0 mt-1 d-flex align-items-center" role="alert">
                    <i class="ri ri-stack-line fs-16"></i>
                    <div class="flex-grow-1 text-reset ms-2">
                        <b>Composición</b>
                    </div>
                    <div class="flex-shrink-0">
                        <a href="#!" class="text-primary text-decoration-underline me-2" click="duplicarItem(item)"><b>Duplicar</b></a>
                        <a href="#!" class="text-success text-decoration-underline" click="agregarDetalle(item)"><b>Agregar</b></a>
                    </div>
                  </div>

                  <div class="">
                    <table class="table table-bordered table-nowrap nowrap fs-12">
                      <thead>
                        <tr>
                          <th>Articulo</th>
                          <th>Tipologia</th>
                          <th>Cant.</th>
                          <th>Largo</th>
                          <th>Ancho</th>
                          <th>M2 Unit</th>
                          <th>Unidad</th>
                          <th>$/Total</th>
                          <th style="min-width: 200px">Notas</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>

                        <comp-cotizacion-item-line v-for="(detalle, index) in item.detalles" :key="index" :detalle="detalle" />

                      </tbody>
                      <tfoot style="background-color: #f1f1f173; cursor: pointer;" click="agregarDetalle(item)">
                        <tr>
                          <td colspan="9">
                            <h6 class="m-0 text-muted">
                              <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo detalle
                            </h6>
                          </td>
                          <td></td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>



                </div>
              </div>
            </div>
          </div>
        </div>
      </draggable>
    </div>
  `,
});
