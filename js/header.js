const HeaderApp = {
  data() {
    return {
      PLANTA: "",
      tipo: "",
    };
  },
  created() {
    // Obtener los valores de $_SESSION o usar datos de prueba
    //this.nombre = 'Nombre de Usuario';
    // this.tipo = 'Tipo de Usuario';
  },
  template: `
    <div class="cabecera">
  <div class="cabecera-logo-izq">
    <img src="img/logo_gonher.png" alt="Grupo Gonher">
  </div>

  <div class="cabecera-centro">
    <h1 class="titulo">EAD Tracking System</h1>
    <span class="subtitulo-header">Equipos de Alto Desempeño</span>
  </div>

  <div class="cabecera-logo-der">
    <img src="img/opex.png" alt="Logo Sistema">
  </div>
</div>

    `,
};

const headerApp = Vue.createApp(HeaderApp);

headerApp.mount("#header-app");
