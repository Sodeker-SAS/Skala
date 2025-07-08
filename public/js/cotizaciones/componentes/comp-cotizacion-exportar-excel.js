Vue.component("comp-cotizacion-exportar-excel", {
  name: "comp-cotizacion-exportar-excel",
  data: function () {
    return {
      cotizaciones: []
    };
  },
  methods: {
    ExportarExcelCotizacion() {
      console.log("importando");

      window.open("/GenerarExcelCotizacion", "_blank");
    },

    async ExportarPDFCotizacion() {
      console.log("ExportarPDFCotizacion");
        window.scrollTo(0, 0);
          setTimeout(() => {
            return new Promise((resolve) => {
              const fileName = `Cotizacion-${new Date().toISOString()}.pdf`;
              const items = this.datosItems || [];

              const ContenidoEncabezado = `
                <div style="width: 95%; padding-left:20px; padding-right:20px; padding-bottom: 5px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                  <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px; ">
                    <img src="http://localhost:8000/build/images/ventanar_logo_2.png" alt="Logo" style="width: 140px; height: auto;">
                  </div>
                  <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                    <p style="margin: 0; font-size: 12px"><strong>PROPUESTA DE PRESUPUESTO</strong></p>
                    <p style="margin: 0; font-size: 12px;">N° Cotizacion: 28272A</p>
                  </div>
                  <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                    <p style="margin: 0; font-size: 9px;"><strong>CODIGO:</strong> 55654</p>
                    <p style="margin: 0; font-size: 9px;"><strong>FECHA:</strong> 15-11-2022</p>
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
                    <p style="margin: 0; font-size: 10px; padding:5px;"><strong>COTIZACION PROYECTO: CENTRO COMERCIAL CAÑAVERAL TORRE 2</strong></p>
                  </div>
                </div>

                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Cliente: </strong>MENSULA</p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Email: </strong>germanm1853@gmail.com</p>
                    </div>
                  </div>
                  <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Telefono: </strong>3026367717</p>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Numero: </strong>3026367717</p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Movil: </strong>C3026367717</p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Direccion: </strong>Calle 123 # 45-67</p>
                    </div>
                  </div>
                  <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black; border-top:0px">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Ciudad: </strong>Bucaramanga</p>
                    </div>
                  </div>
                </div>

                <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                  <div style="text-align: center;  width: 95%;">
                    <p style="margin: 0; font-size: 9px; padding:5px; font-weight:bold;">CONSOLIDADO DE CARPINTERIA EN ALUMINIO CON ACABADO: POL GRIS ASTRAL MATE</p>
                  </div>
                </div>
              `

              const crearItemHTML = (item, index) => `
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 10%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Item:1 </strong></p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Serie:</strong> ALN_3890,ALFAJIA,ALN_C</p>
                    </div>
                  </div>
                  <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Ubicacion: </strong>FFA NORTE-ORIENTE</p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 20%; border-top: 1px solid black; border-bottom: 1px solid black; border-right: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Tipo: </strong>V-01</p>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Largo: </strong> 370</p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Alto: </strong>3,44</p>
                    </div>
                  </div>
                  <div style="text-align: left; padding-left:10px; width: 50%; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Cantidad: </strong>20</p>
                    </div>
                  </div>
                  <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black; border-top:0px">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Area:: </strong>25,46</p>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px dashed #b3b3b3; border-left: 1px solid black; border-right:1px solid black;">
                    <div style="padding: 5px; display: flex; justify-content: space-between; align-items: center;">
                      <span style="font-size: 9px;"><strong>Precio Unitario:</strong></span>
                      <span style="font-size: 9px;">$ 631.543,00</span>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px dashed #b3b3b3; border-left: 1px solid black; border-right:1px solid black;">
                    <div style="padding: 5px; display: flex; justify-content: space-between; align-items: center;">
                      <span style="font-size: 9px;"><strong>Precio $/m2:</strong></span>
                      <span style="font-size: 9px;">$ 631.543,00</span>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px solid black; border-left: 1px solid black; border-right:1px solid black;">
                    <div style="padding: 5px; display: flex; justify-content: space-between; align-items: center;">
                      <span style="font-size: 9px;"><strong>Precio Total:</strong></span>
                      <span style="font-size: 9px;">$ 631.543,00</span>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px solid black; border-left: 1px solid black; border-right:1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong>Vidrio: </strong> LAMINADO CRUDO 4MM INC + PVB 0.38 INC +4MM INC</p>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px solid black; border-left: 1px solid black; border-right:1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; "><strong></strong> [370x3440] SISTEMA SERIE VENTANA 3890</p>
                    </div>
                  </div>
                </div>
                <div style="width: 95%; display: flex;">
                  <div style="text-align: left; padding-left:10px; width: 100%; border-bottom: 1px solid black; border-left: 1px solid black; border-right:1px solid black;">
                    <div style="padding:5px;">
                      <p style="margin: 0; font-size: 9px; ">***CINTA POLYMASK POR UNA CARA,PISAVIDRIO RECTO POR D,PERFIL ZOCALO EN LA PARTE INFERIOR,ALFAJIA EN ALUMINIO DE 11.5 CMS,VIDRIO A TOPE HORIZONTAL A 1560MM DEL PISO,NO INCLUYE ASEO GENERAL*Son 37 unidades ffa norte y 8 unidades ffa oriente</p>
                    </div>
                  </div>
                </div>
                <hr style="width: 95%; margin-left:0px">
              `;

              let ContenidoItems =`
              `;

              const bloquesPaginas = [];
              if (items.length > 0) {
                let pagina1 = ContenidoEncabezado;
                for (let i = 0; i < Math.min(3, items.length); i++) {
                  pagina1 += crearItemHTML(items[i], i);
                }
                bloquesPaginas.push(`<div>${pagina1}</div>`);

                for (let i = 3; i < items.length; i += 4) {
                  let bloque = '';
                  for (let j = i; j < i + 4 && j < items.length; j++) {
                    bloque += crearItemHTML(items[j], j);
                  }
                  bloquesPaginas.push(`<div>${bloque}</div>`);
                }
              }

              const Contenido =` 
              <div class="pagina">
                <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                  <div style="text-align: left;">
                    <p style="margin: 0;">Cotizacion: 28272A</p>
                  </div>
                  <div style="text-align: center; margin-left:80px; flex-grow: 1;">
                    <p style="margin: 0;">Pagina:</p>
                  </div>
                  <div style="text-align: right;">
                    <p style="margin: 0;">Fecha de generación:</p>
                  </div>
                </div>
                ${bloquesPaginas.join("")}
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

              const div = document.createElement("div");
              div.id = "pdf-content";
              div.style.width = "100%";
              div.style.padding = "10px";
              div.innerHTML = Contenido
              document.body.appendChild(div);

              const opciones = {
                margin: [0, 10, 0, 0],
                filename: fileName,
                image: {
                  type: "jpeg",
                  quality: 0.98,
                },
                html2canvas: {
                  scale: 2,
                },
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
                resolve();
              });
            });
          }, 300);
    },



  },
  template: /* vue-html */ `
  <div id="boton_exportar">
    <div class="dropdown">
      <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
        Exportar 
      </button>
      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        <a style="cursor: pointer;" class="dropdown-item" @click="ExportarExcelCotizacion">Exportar Excel</a>
        <a style="cursor: pointer;" class="dropdown-item" @click="ExportarPDFCotizacion">Exportar PDF</a>
      </div>
    </div>
  </div>
  `,
});



  // <div style="width: 95%; display: flex;">
  //   <div style="text-align: left; padding-left:10px; width: 50%;">
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>NOTA: Los precios unitarios NO INCLUYEN AIU ni IVA</strong>
  //       </p>
  //       <p>Area total de las estructuras: 54</p>
  //     </div>
  //   </div>
  //   <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black; ">
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Costo Directo: </strong>3244343
  //       </p>
  //     </div>
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Administracion: </strong>3244343
  //       </p>
  //     </div>
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Imprevistos: </strong>3244343
  //       </p>
  //     </div>
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Utilidad: </strong>3244343
  //       </p>
  //     </div>
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Subtotal: </strong>3244343
  //       </p>
  //     </div>
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Iva Sobre Utilidad: </strong>3244343
  //       </p>
  //     </div>
  //   </div>
  // </div>
  //   <div style="width: 95%; display: flex; margin-top:5px">
  //   <div style="text-align: left; padding-left:10px; width: 100%; border: 1px solid black; border-left: 1px solid black; border-right:1px solid black;">
  //     <div style="padding:10px;">
  //       <p style="margin: 0; font-size: 11px; ">
  //         <strong>Total: </strong>$ 631543
  //       </p>
  //     </div>
  //   </div>
  // </div>