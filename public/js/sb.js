// sélectionnez les éléments HTML nécessaires
const doctorCheckbox = document.querySelector('#doctor');
const doctorInfoDiv = document.querySelector('#doctorinformations');
const imagingManagerCheckbox = document.querySelector('#medicaldiagnosticimagingmanager');
const imagingManagerInfoDiv = document.querySelector('#medicaldiagnosticimagingcenterinfo');
const labManagerCheckbox = document.querySelector('#medicalanlysislaboratorymanager');
const labManagerInfoDiv = document.querySelector('#medicalanlysislaboratoryinfo');

// fonction pour afficher/masquer les informations du médecin
function toggleDoctorInfo() {
  if (doctorCheckbox.checked) {
    doctorInfoDiv.style.display = 'block';
  } else {
    doctorInfoDiv.style.display = 'none';
  }
}

// fonction pour afficher/masquer les informations du gestionnaire d'imagerie
function toggleImagingManagerInfo() {
  if (imagingManagerCheckbox.checked) {
    imagingManagerInfoDiv.style.display = 'block';
  } else {
    imagingManagerInfoDiv.style.display = 'none';
  }
}

// fonction pour afficher/masquer les informations du gestionnaire de laboratoire
function toggleLabManagerInfo() {
  if (labManagerCheckbox.checked) {
    labManagerInfoDiv.style.display = 'block';
  } else {
    labManagerInfoDiv.style.display = 'none';
  }
}

// écoutez les changements de la case à cocher pour chaque type de professionnel médical
doctorCheckbox.addEventListener('change', toggleDoctorInfo);
imagingManagerCheckbox.addEventListener('change', toggleImagingManagerInfo);
labManagerCheckbox.addEventListener('change', toggleLabManagerInfo);
