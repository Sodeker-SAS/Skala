var vue_synilogy = new Vue({
    el: "#appx",
    data: {
        accesorios: [],
        did: "",
        sid: "",
        synologyBaseUrl:
            "did=G4LbGDi1Bn_skSrU3dM1P_Wf9v10MYpYoG5se6_x_iisFRSoqYVDaLVWSuy29K4pVw_EwPSAx9P2fOTmA3bHgg; id=jZPuxwILz3yhAjxD4Z77tjTGXh_8wEw7AkgKUWYvhcgy6s64X0P2W_5dnqvrD986GFfm13KlERLKw-Id1-vkRQ",
    },
    methods: {
        getRetrieve() {
            const url = "https://sodeker.ddns.net:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all";
            const myHeaders = new Headers();
            myHeaders.append("Accept", "application/json");
            myHeaders.append("Cookie", "did=zfnLc8K6znucIAEo9ihqFpISPOENsd5sOGE55jvzAssOS2hvuxmg00aIJ137MZiM3HhxGrcUt7zs6-tIbt1u6Q; id=D5IL0qgU-hs9iWFuq17f6rWGuMMedFS1It51YYhPtv0qYKegO2T_hBkNOh8zsVQ6x4lVEGLTOda4zgPteJTQ4s");
            myHeaders.append("mode", "no-cors");

            const requestOptions = {
                method: "GET",
                headers: myHeaders,
                redirect: "follow"
            };

            fetch(url, requestOptions)
                .then((response) => response.json())
                .then(function (result) {
                    console.log(result);
                })
                .catch((error) => console.log("error", error));
        },
        getTokenSynology() {
            // let host = "190.0.27.6:5000";
            // let user = "skala";
            // let password = "N0fEkYdw";
            // var url = `https://${host}/webapi/auth.cgi?api=SYNO.API.Auth&version=3&method=login&account=${user}&passwd=${password}&session=FileStation&format=cookie`;
            // var myHeaders = new Headers();
            // myHeaders.append("Accept", "application/json");
            // myHeaders.append("Cookie", this.synologyBaseUrl);

            // var requestOptions = {
            //     method: "GET",
            //     headers: myHeaders,
            //     redirect: "follow",
            // };

            // fetch(url, requestOptions)
            //     .then((response) => response.json())
            //     .then(function (result) {
            //         console.log(result);
            //     })
            //     .catch((error) => console.log("error", error));

            vue_global.ajax_peticion("obtenerTokenApiBackSynology", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.sid = respuesta.token;
                },
            ]);
        },
    },
    mounted() {
        this.getRetrieve();
        // this.getTokenSynology();
    },
});
