Vue.component("comp-cotizacion-item-line", {
  name: "comp-item-line",
  data: function () {
    return {
      
    };
  },
  methods: {

  },
  computed: {},
  props: ["detalle"],
  mounted() {

  },
  template: /* vue-html */ `
    <tr>
      <td class="priority-cell">{{detalle.articulo}}
        <div class="priority-dropdown">
          <input type="text" placeholder="Buscar una opción…" />
          <div class="header">Selecciona o crea una opción</div>
          <ul>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
            <li data-value="VENTANA TORINO"><span class="dot" style="background:#d4edda"></span><span class="label">VENTANA TORINO</span></li>
            <li data-value="FACHADA CW50"><span class="dot" style="background:#fff3cd"></span><span class="label">FACHADA CW50</span></li>
            <li data-value="VENTANA TOSCANA"><span class="dot" style="background:#f8d7da"></span><span class="label">VENTANA TOSCANA</span></li>
          </ul>
        </div>
      </td>
      <td class="priority-cell">{{detalle.tipologia}}
        <div class="priority-dropdown">
          <input type="text" placeholder="Buscar una opción…" />
          <div class="header">Selecciona una opción</div>
          <ul>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
            <li data-value="OX"><span class="label">OX</span></li>
            <li data-value="XO"><span class="label">XO</span></li>
            <li data-value="OXO"><span class="label">OXO</span></li>
          </ul>
        </div>
      </td>
      <td class="editable">{{detalle.cantidad}}</td>
      <td class="editable">{{detalle.largo}}</td>
      <td class="editable">{{detalle.ancho}}</td>
      <td class="editable">{{detalle.m2unitario}}</td>
      <td class="editable">{{detalle.unidad}}</td>
      <td class="editable">$ {{detalle.valor_total}}</td>
      <td class="editable">{{detalle.notas}}</td>
      <td class="py-0">
        <div class="hstack gap-3 fs-15">
          <a href="javascript:void(0);" class="link-primary"><i class="ri-settings-4-line"></i></a>
          <a href="javascript:void(0);" class="link-danger"><i class="ri-delete-bin-5-line"></i></a>
        </div>
      </td>
    </tr>

  `,
});
