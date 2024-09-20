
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
            const now = new Date();

            // Encuentra el primer día del mes actual
            const firstDayOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
            // Encuentra el último día del mes actual
            const lastDayOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);

            // Formatea las fechas al formato deseado
            const options = { day: '2-digit', month: 'short', year: 'numeric' };
            const formattedFirstDay = firstDayOfMonth.toLocaleDateString('en-GB', options);
            const formattedLastDay = lastDayOfMonth.toLocaleDateString('en-GB', options);

            // Combina las fechas formateadas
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