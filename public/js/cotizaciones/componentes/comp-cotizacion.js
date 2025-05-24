Vue.component("comp-cotizacion", {
  name: "comp-cotizacion",
  data: function () {
    return {
      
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
          document.querySelectorAll('td.priority-cell .priority-dropdown.show')
            .forEach(dd => dd.classList.remove('show'));
        }
      });

    },
  },
  computed: {},
  props: [],
  mounted() {
    this.initInputs();
  },
  template: /* vue-html */ `
    <div class="container-fluid px-0" id="cotizacion">
    
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Cotización - 012435 V.01</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                  <a href="javascript: void(0);">Projects</a>
                </li>
                <li class="breadcrumb-item active">Create Project</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-9">

          <comp-cotizacion-form-info-general/>
          <comp-cotizacion-items/>
          <div class="card" id="card-botones" >
            <div class="card-body">
              <div class="d-flex align-items-start gap-3">
                <button type="button" class="btn btn-success btn-label right ms-auto nexttab nexttab" data-nexttab="pills-experience-tab" @click="FinalizarCotizacion()">
                  <i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i>Finalizar
                </button>
              </div>
            </div>
          </div>
          
        </div>
      </div>


    </div>
  `,
});
