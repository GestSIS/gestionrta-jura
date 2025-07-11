<template>
  <div class="row">
    <div class="col-6">
      <base-card>
        <template #header>
          <h2>Contacts</h2>
        </template>
        <template #body>
          <p>
            <strong> Police cantonale - Bureau RTA</strong>
            <br />
            Prés-Roses
            <br />
            2800 Delémont
            <br />
            <a href="tel:+41324206804">032 420 68 04</a> ou
            <a href="tel:+41324206803">032 420 68 03</a>
            <br />
            <a href="mailto:poc.rta@jura.ch">poc.rta@jura.ch</a><br />
            <a href="mailto:christine.gigon@jura.ch">christine.gigon@jura.ch</a><br />
            <a href="mailto:philippe.vallat@jura.ch">philippe.vallat@jura.ch</a>
          </p>
          <p>
            <strong>ECA-Jura</strong>
            <br />
            Rue de la Gare 14
            <br />
            2350 Saignelégier
            <br />
            <a href="+41320329521840">032 032 952 18 40</a>
            <br />
            <a href="mailto:info@eca-jura.ch">info@eca-jura.ch</a>
          </p>
        </template>
      </base-card>
    </div>
    <div class="col-6">
      <base-card>
        <template #header>
          <h2>Liens</h2>
        </template>
        <template #body>
          <ul>
            <li>
              <a
                href="https://wwws.jura.ch/DIN/POC/Operations-et-circulation/RTA-Jura/RTA-Jura-Reseau-de-Transmission-des-Alarmes-pour-le-Canton-du-Jura.html#"
                target="_blank"
                >Bureau RTA</a
              >
            </li>
            <li><a href="https://www.eca-jura.ch/" target="_blank">ECA-Jura</a></li>
            <li><a href="https://www.jura.ch/" target="_blank">Canton du Jura</a></li>
            <li>
              <a href="https://gestsis.ch/" target="_blank">GestSIS</a>
            </li>
            <li><a href="https://www.crisd.ch/" target="_blank">CRISD</a></li>
            <li>
              <a href="https://www.pompiers-porrentruy.ch/" target="_blank">CRISP</a>
            </li>
            <li>
              <a href="https://csp-tramelan.ch/" target="_blank">CR Tramelan</a>
            </li>
            <li><a href="https://sis-hs.ch/" target="_blank">SIS Haute-Sorne</a></li>
            <li>
              <a href="http://sis-regional-basse-allaine.ch" target="_blank">SIS Basse-Allaine</a>
            </li>
            <li>
              <a href="https://pompiers-mont-terri.ch/" target="_blank">SIS Mont-Terri </a>
            </li>
            <li>
              <a href="https://sis-vendline.ch/" target="_blank">SIS Vendline</a>
            </li>
          </ul>
        </template>
      </base-card>
    </div>
  </div>
</template>

<style>
@media (min-width: 1024px) {
  .about {
    min-height: 100vh;
    display: flex;
    align-items: center;
  }
}
</style>
