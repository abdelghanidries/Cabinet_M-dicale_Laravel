const checkbox = document.getElementById('doctor');
const checkbox1 = document.getElementById('medicaldiagnosticimagingmanager');
const checkbox2 = document.getElementById('medicalanlysislaboratorymanager');


const box = document.getElementById('doctorinformations');
const box1 = document.getElementById('medicaldiagnosticimagingcenterinfo');
const box2 = document.getElementById('medicalanlysislaboratoryinfo');

const cdv = document.getElementById('checkbox-div');
const cdv1 = document.getElementById('checkbox-div1');
const cdv2 = document.getElementById('checkbox-div2');


checkbox.addEventListener('click', function handleClick() {
  if (checkbox.checked) {
    box.style.display = 'block';
    cdv1.style.display='none';
    cdv2.style.display='none';
    

    

  } else {
    box.style.display = 'none';  
    cdv1.style.display='block';
    cdv2.style.display='block';
  }
});
checkbox1.addEventListener('click', function handleClick() {
    if (checkbox1.checked) {
      box1.style.display = 'block';
      cdv.style.display='none';
      cdv2.style.display='none';
    } else {
      box1.style.display = 'none';
      cdv.style.display='block';
      cdv2.style.display='block';
    }
  });
  checkbox2.addEventListener('click', function handleClick() {
    if (checkbox2.checked) {
      box2.style.display = 'block';
      cdv.style.display='none';
      cdv1.style.display='none';
      
    } else {
      box2.style.display = 'none';
      cdv.style.display='block';
      cdv1.style.display='block';
    }
  });
