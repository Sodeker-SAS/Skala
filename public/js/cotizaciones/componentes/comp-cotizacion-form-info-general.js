Vue.component("comp-cotizacion-form-info-general", {
  name: "comp-form-info-general",
  data: function () {
    return {
      
    };
  },
  methods: {

  },
  computed: {},
  props: [],
  mounted() {
    
  },
  template: /* vue-html */ `
    <div>


      <div class="card mt-2 mb-3">
        <div class="card-body p-0" style="margin-inline: 0px !important;">
          <div class="accordion-item border-0">
            <h2 class="accordion-header border-bottom" id="headingOne">

              <div class="d-flex align-items-center p-2 shadow-none collapsed p-3" 
              role="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#collapseOne" 
              aria-expanded="false" 
              aria-controls="collapseOne">
                <i class="ri ri-file-list-2-line fs-16 text-primary me-2"></i>
                <h5 class="card-title mb-0 flex-fill">Información general</h5>

                <i class="ri ri-arrow-down-s-line fs-18 ms-auto"></i>
              </div>

            </h2>
      
            <div
              id="collapseOne"
              class="accordion-collapse collapse"
              aria-labelledby="headingOne"
              data-bs-parent="#accordionExample"
            >
              <div class="accordion-body p-3">
                <div>
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Cliente</label>
                        <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Obra</label>
                        <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title">
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación cotización</label>
                        <select class="form-select" id="project-title-input">
                          <option selected>Seleccione...</option>
                          <option value="1">Proyecto Nuevo</option>
                          <option value="2">Exportación</option>
                          <option value="3">Recotización</option>
                          <option value="4">Adicional</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación obra</label>
                        <select class="form-select" id="project-title-input">
                          <option selected>Seleccione...</option>
                          <option value="1">Institucional</option>
                          <option value="2">Vivienda</option>
                        </select>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Fecha estimada contratación</label>
                        <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Fecha estimada instalación</label>
                        <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Observaciones</label>
                        <textarea class="form-control" id="project-title-input" rows="3" placeholder="Enter project title"></textarea>
                      </div>
                    </div>
                  </div>
                  
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>


    </div>
  `,
});
