let autocomplete, autocomplete2;
let address1Field, address1Field2;
let departmentField, departmentField2; // Departamento
let provinceField, provinceField2; // Provincia
let districtField, districtField2; // Distrito

// Normaliza texto para comparación: minúsculas + sin tildes
function normalizeStr(str) {
    return str
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}

// Busca y selecciona la opción del select que coincida con el texto dado
function setSelectByText(selectEl, text) {
    const normalized = normalizeStr(text);
    let matched = false;
    const options = selectEl.querySelectorAll('option');
    options.forEach(option => {
        if (normalizeStr(option.textContent) === normalized) {
            jQuery(selectEl).val(option.value).trigger('change');
            matched = true;
        }
    });
    // Fallback: intentar setear directo por valor
    if (!matched) {
        jQuery(selectEl).val(text).trigger('change');
    }
}

window.initAutocomplete = function() {
    // SHIPPING
    address1Field = document.querySelector("#shipping_address_1");
    departmentField = document.querySelector("#shipping_state"); // Departamento
    provinceField = document.querySelector("#shipping_city"); // Provincia (CORRECTO)
    districtField = document.querySelector("#shipping_district"); // Distrito (CORRECTO)

    if (address1Field) {
        autocomplete = new google.maps.places.Autocomplete(address1Field, {
            fields: ["address_components", "geometry"],
            types: ["address"],
            componentRestrictions: { country: "PE" }
        });

        address1Field.focus();
        autocomplete.addListener("place_changed", fillInAddress);
    }

    // BILLING
    address1Field2 = document.querySelector("#billing_address_1");
    departmentField2 = document.querySelector("#billing_state"); // Departamento
    provinceField2 = document.querySelector("#billing_city"); // Provincia (CORRECTO)
    districtField2 = document.querySelector("#billing_district"); // Distrito (CORRECTO)

    if (address1Field2) {
        autocomplete2 = new google.maps.places.Autocomplete(address1Field2, {
            fields: ["address_components", "geometry"],
            types: ["address"],
            componentRestrictions: { country: "PE" }
        });

        address1Field2.focus();
        autocomplete2.addListener("place_changed", fillInAddress2);
    }
};

function fillInAddress() {
  const place = autocomplete.getPlace();
  let address1 = "";
  let departamento = "";
  let provincia = "";
  let distrito = "";

  for (const component of place.address_components) {
      const type = component.types[0];

      switch (type) {
          case "street_number":
              address1 = `${component.long_name} ${address1}`;
              break;
          case "route":
              address1 += component.short_name;
              break;
          case "administrative_area_level_1": // Departamento
              departamento = component.long_name;
              
              // Mapeo de departamentos especiales
              if (departamento === "Gobierno Regional de Lima") {
                  departamento = "Lima Provincias";
              } else if (departamento === "Provincia de Lima") {
                  departamento = "Lima Metropolitana";
              } else if (departamento === "Callao") {
                  departamento = "El Callao";
              }

              // Seleccionar el option usando comparación normalizada
              setSelectByText(departmentField, departamento);
              break;
          case "administrative_area_level_2": // Provincia
              provincia = component.long_name;
              provinceField.value = provincia;
              break;
          case "administrative_area_level_3": // Distrito
          case "locality": 
              distrito = component.long_name;
              districtField.value = distrito;
              districtField2.value = distrito;
              break;
          case "country":
              jQuery("#shipping_country").val(component.short_name).trigger('change');
              break;
      }
  }

  address1Field.value = address1;

  console.log("📍 SHIPPING:");
  console.log("Departamento: " + departamento);
  console.log("Provincia: " + provincia);
  console.log("Distrito: " + distrito);
}

function fillInAddress2() {
  const place = autocomplete2.getPlace();
  let address1 = "";
  let departamento = "";
  let provincia = "";
  let distrito = "";

  for (const component of place.address_components) {
      const type = component.types[0];

      switch (type) {
          case "street_number":
              address1 = `${component.long_name} ${address1}`;
              break;
          case "route":
              address1 += component.short_name;
              break;
          case "administrative_area_level_1": // Departamento
              departamento = component.long_name;
              
              // Mapeo de departamentos especiales
              if (departamento === "Gobierno Regional de Lima") {
                  departamento = "Lima Provincias";
              } else if (departamento === "Provincia de Lima") {
                  departamento = "Lima Metropolitana";
              } else if (departamento === "Callao") {
                  departamento = "El Callao";
              }

              // Seleccionar el option usando comparación normalizada
              setSelectByText(departmentField2, departamento);
              break;
          case "administrative_area_level_2": // Provincia
              provincia = component.long_name;
              provinceField2.value = provincia;
              break;
          case "administrative_area_level_3": // Distrito
          case "locality": 
              distrito = component.long_name;
              districtField2.value = distrito;
              break;
          case "country":
              jQuery("#billing_country").val(component.short_name).trigger('change');
              break;
      }
  }

  address1Field2.value = address1;

  console.log("📍 BILLING:");
  console.log("Departamento: " + departamento);
  console.log("Provincia: " + provincia);
  console.log("Distrito: " + distrito);
}
