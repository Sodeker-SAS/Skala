Vue.component("comp-cotizacion-items", {
  name: "comp-cotizacion-items",
  data: function () {
    return {
      items: [],
      registroNuevoItem: {
        ref: 'V-01',
        ubicacion: 'PISO 1',
        cantidad: '1',
        largo: '1000',
        alto: '1000',
        notas: ''
      },

      sistemas: [], // para seleccionar en comp-item-cotizacion-item-line (se hace desde aca para solo traer la data una vez)
      sistemasCategorias: [], // para comp-item-cotizacion-item-line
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

    initData() {
      vue_global.ajax_peticion("ListarArticulosCotizacion", null, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.sistemas = respuesta.sistemas || [];
            this.sistemasCategorias = respuesta.sistemas_categorias || [];
          }
        }
      ])
    },

    CrearNuevoItemCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        ref: this.registroNuevoItem.ref,
        ubicacion: this.registroNuevoItem.ubicacion,
        cantidad: this.registroNuevoItem.cantidad,
        largo: this.registroNuevoItem.largo,
        alto: this.registroNuevoItem.alto,
        notas: this.editor ? this.editor.getData() : this.registroNuevoItem.notas
      };

      vue_global.ajax_peticion("CrearNuevoItemCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.items.push(respuesta.item);
            Swal.fire({
              title: "Éxito",
              text: "El nuevo item ha sido creado exitosamente.",
              icon: "success",
              timer: 2000,
            });
            $("#modal-nuevo-item").modal("hide");

          }
        } 
      ]);
    },

    AgregarDetalleItem(idItem) {
      this.items = this.items.map(item => {
        if (item.id === idItem) {
          let num_random = Math.floor(Math.random() * 1000) + 1; // Genera un número aleatorio entre 1 y 1000
          item.detalles.push(
            {"id_item": idItem ,"id_usuario_crea":2,"created_at":"2025-06-04T19:48:25.000000Z","id_usuario_modifica":2,"updated_at":"2025-06-04T19:48:25.000000Z","id":num_random}
          );
        }
        return item;
      });
    }


    
  },
  computed: {},
  props: [
    "idCotizacion"
  ],
  mounted() {
    // this.initInputs();
    this.initEditor();
    this.initData();
    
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
              <button type="button" class="btn btn-primary " @click="CrearNuevoItemCotizacion()">Guardar</button>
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
        :index="index"
        :sistemas="sistemas"
        :sistemas-categorias="sistemasCategorias"
        :key="'item-' + index"
        @agregar-detalle="AgregarDetalleItem">
      </comp-cotizacion-item>

      <div class="card mb-2" v-if="items.length === 0">
        <div class="card-body text-center my-3">
          <img src="/storage/recursos/producto.png" alt="No hay items" class="img-fluid mb-3" style="max-width: 100px;">
          <h6 class="text-muted">No hay items agregados</h6>
        </div>
      </div>

    </div>
  `,
});
