
var app = new Vue({
    el: "#app",

    data: {
        TipoUser: "",
        rangoFechas: "",
        fechas:"",

        informacionMapa: [],
        mostrar: false,
    }, 

    methods: {
        TraerTipoUsuario(){
            vue_global.ajax_peticion("TraerTipoUsuario", null, [
                (respuesta) => {
                    this.TipoUser = respuesta.TipoUser;
                }
            ])
        }, 

        ConvertirFecha(fechaRango) {
            const fechas = fechaRango.split(' to ');

            let rangoFechas = {
                fechaInicio: "",
                fechaFin: ""
            };
            
            fechas.forEach((fecha, index) => {
                const meses = {
                    Jan: '01', Feb: '02', Mar: '03', Apr: '04', May: '05', Jun: '06',
                    Jul: '07', Aug: '08', Sep: '09', Oct: '10', Nov: '11', Dec: '12'
                };
                
                // Separar la fecha y remover la coma del mes si existe
                const partes = fecha.split(' ');
                const dia = partes[0].padStart(2, '0');
                const mes = meses[partes[1].replace(',', '')]; // Remover la coma del mes
                const año = partes[2];
                
                if (index == 0) {
                    rangoFechas.fechaInicio = `${año}-${mes}-${dia}`;
                }else{
                    rangoFechas.fechaFin = `${año}-${mes}-${dia}`;
                }

            });

            return rangoFechas;
        },

        FiltrarFechas() {

            this.rangoFechas = this.ConvertirFecha(this.fechas);
            this.IniciarDashboard();
            this.TraerInformacionMapa();
        },

        TraerInformacionMapa(){
            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin
            }

            vue_global.ajax_peticion("TraerInformacionMapa", registro, [
                (respuesta) => {

                    const totalGeneral = respuesta.InformacionMapa.reduce((acumulador, {total}) => acumulador + total, 0);

                    const informacionMapa = respuesta.InformacionMapa.map(({departamento, total}) => {
                        const porcentaje = Math.round((total / totalGeneral) * 100);
                        return { departamento, total,  porcentaje };
                    });

                    informacionMapa.sort((a, b) => b.porcentaje - a.porcentaje);

                    // Ahora informacionMapa está ordenado, lo asignamos a la propiedad del componente
                    this.informacionMapa = informacionMapa;
                }
            ])
        },

        ObtenerFechaMounted() {
            let now = new Date();
            // Obtener el primer y último día del mes actual
            let firstDayOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
            let lastDayOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
            // Función personalizada para formatear la fecha
            function formatDate(date) {
                const day = date.getDate().toString().padStart(2, '0'); // Asegura que el día siempre sea de 2 dígitos
                const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                const month = monthNames[date.getMonth()]; // Obtiene el nombre del mes abreviado
                const year = date.getFullYear();
                return `${day} ${month} ${year}`;
            }
            // Formatear el primer y último día del mes usando la función personalizada
            let formattedFirstDay = formatDate(firstDayOfMonth);
            let formattedLastDay = formatDate(lastDayOfMonth);
            // Devolver el rango de fechas
            return `${formattedFirstDay} to ${formattedLastDay}`;
        },

        IniciarDashboard(){
            this.mostrar = false;
            setTimeout(() => {
                this.mostrar = true;
            }, 100);
        },
    },

    mounted () {
        this.TraerTipoUsuario();
        this.fechas = this.ObtenerFechaMounted();
        this.rangoFechas = this.ConvertirFecha(this.fechas);
        this.IniciarDashboard();
        this.TraerInformacionMapa();
    }
});