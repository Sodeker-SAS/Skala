Vue.component('draggable', window.vuedraggable);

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
  
      ],
      registroNuevoItem: {
        ref: '',
        ubicacion: '',
        cantidad: '',
        largo: '',
        alto: '',
        notas: ''
      },
      editor: null, // para CKEditor
    };
  },
  methods: {
    NuevoItem() {
      $("#modal-nuevo-item").modal("show");
    },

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

    initEditor() {
      const editorConfig = {
        toolbar: [ 'bold', 'bulletedList', 'numberedList' ]
      };
    
      let editorElement = document.getElementById("notas_item");
    
      if (this.editor) {
        // Si ya está inicializado, sólo refrescamos el contenido
        this.editor.setData(this.registroNuevoItem.notas || "");
      } else {
        ClassicEditor
          .create(editorElement, editorConfig)
          .then(editor => {
            this.editor = editor;
            if (this.registroNuevoItem.notas) {
              editor.setData(this.registroNuevoItem.notas);
            }
          })
          .catch(error => console.error('Error initializing the editor:', error));
      }
    },

    editordata() {
      console.log(this.editor.getData());
      
    }
    
    
  },
  computed: {},
  props: [],
  mounted() {
    this.initInputs();
    this.initEditor();
    
    $('[data-bs-toggle="tooltip"]').tooltip("dispose");
    $('[data-bs-toggle="tooltip"]').tooltip();
  },
  template: /* vue-html */ `
    <div>


      <div id="modal-nuevo-item" class="modal fade" tabindex="-1" aria-labelledby="label-modal-nuevo-item" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="label-modal-nuevo-item">Nuevo Item</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-6">
                  <label class="form-label d-flex align-items-center" for="item-input"> Referencia arq. <i class="ri ri-information-line ms-2 text-muted" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Referencia arquitectónica. Ejemplo: V-1, PV-2"></i>
                  </label>
                  <input type="text" class="form-control" id="ref-item" placeholder="Ingrese referencia" v-model="registroNuevoItem.ref">
                </div>
                <div class="col-6">
                  <label class="form-label d-flex align-items-center" for="item-input"> Ubicación <i class="ri ri-information-line ms-2 text-muted" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Ingrese la ubicación del item en el proyecto. Por ejemplo: Piso 2, Sector A, Baño, etc."></i>
                  </label>
                  <input type="text" class="form-control" id="item-input" placeholder="Ingrese ubicación" v-model="registroNuevoItem.ubicacion">
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-6">
                  <label class="form-label" for="item-input">Cantidad</label>
                  <input type="number" class="form-control" id="item-input" placeholder="Ingrese cantidad" v-model="registroNuevoItem.cantidad">
                </div>
                <div class="col-3">
                  <label class="form-label" for="item-input">Largo</label>
                  <input type="text" class="form-control" id="item-input" v-model="registroNuevoItem.largo">
                </div>
                <div class="col-3">
                  <label class="form-label" for="item-input">Alto</label>
                  <input type="text" class="form-control" id="item-input" v-model="registroNuevoItem.alto">
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-12">
                  <label class="form-label" for="item-input">Notas</label>
                  <textarea id="notas_item" v-model="registroNuevoItem.notas"></textarea>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary " @click="editordata()">Guardar</button>
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->


      <div class="card mb-2">
        <div class="card-header py-2">
          <div class="d-flex align-items-center">
            <i class="ri ri-stack-line fs-16 text-primary me-2"></i>
            <h5 class="card-title mb-0">Items</h5>
            <button type="button" class="btn btn-sm btn-outline-success waves-effect waves-light ms-auto" @click="NuevoItem()"> 
              <i class="ri ri-add-line fs-15 align-middle"></i>Nuevo
            </button>
          </div>
        </div>
        
      </div>
      
      <comp-cotizacion-item v-for="(item, index) in items" 
        :item="item"
        :index="index"></comp-cotizacion-item>

      <div class="card mb-2" v-if="items.length === 0">
        <div class="card-body text-center my-3">
          <img src="/storage/recursos/producto.png" alt="No hay items" class="img-fluid mb-3" style="max-width: 100px;">
          <h6 class="text-muted">No hay items agregados</h6>
        </div>
      </div>
    </div>
  `,
});
