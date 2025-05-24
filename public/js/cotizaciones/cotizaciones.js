var vue_cotizaciones = new Vue({
  el: "#app",
  name: "app",
  data: {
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
  },
  methods: {
    NuevaCotizacion() {
      $("#nueva-cotizacion").css("display", "block");
      $("#pagina_principal").css("display", "none");
    },

    FinalizarCotizacion() {
      $("#info-general-cotizacion").css("display", "none");
      $("#vista-cotizacion").css("display", "block");
      $("#footer-totales").css("display", "block");

      Swal.fire({
        icon: 'success',
        title: 'Cotización guardada',
        text: 'La cotización fue guardada correctamente.',
        showConfirmButton: false,
        timer: 1500
      })
    },
    duplicarItem(item) {
      // Obtener el último índice del array
      let ultimoIndice = (this.items.length - 1) + 1;

      let nuevoItem = {
        item: ultimoIndice + 1 ,
        ref: item.ref,
        largo: item.largo,
        alto: item.alto,
        cantidad: item.cantidad,
        area: item.area,
        valor_unit: item.valor_unit,
        valor_total: item.valor_total,
        ubicacion: item.ubicacion,
        serie: item.serie,
        tipo: item.tipo,
        detalles: item.detalles
      };

      this.items.push(nuevoItem);
    },

    agregarDetalle(item) {
      let nuevoDetalle = {
        articulo: '',
        tipologia: '',
        cantidad: '',
        largo: '',
        ancho: '',
        m2unitario: '',
        unidad: 'UND',
        valor_total: '',
        notas: ''
      };

      item.detalles.push(nuevoDetalle);
      this.$nextTick(() => {
        // Esperar a que el DOM se actualice antes de inicializar los inputs
        this.initInputs();
      });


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
        document.querySelectorAll('td.priority-cell .priority-dropdown.show')
          .forEach(dd => dd.classList.remove('show'));
      }
    });

    },

    Guardar() {
      $("#nueva-cotizacion").css("display", "none");
      $("#pagina_principal").css("display", "block");

      Swal.fire({
        icon: 'success',
        title: 'Cotización guardada',
        text: 'La cotización fue guardada correctamente.',
        showConfirmButton: false,
        timer: 1500
      })
    }
  },
  created() {

  },
  /**
   * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
   */
  mounted() {
    $("#layout-wrapper").css("display", "");
    $("#cargando-skala").css("display", "none");

    // this.initInputs();
  },
});
