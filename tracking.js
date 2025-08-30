document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('trackingForm');
  
    form.addEventListener('submit', function (e) {
      e.preventDefault();
  
      const trackingNumber = document.getElementById('tracking_number').value;
  
      fetch(`track.php?tracking_number=${trackingNumber}`)
        .then(response => response.text())
        .then(data => {
          document.getElementById('result').innerHTML = data;
        })
        .catch(err => {
          document.getElementById('result').innerHTML = '<p>Error retrieving tracking info.</p>';
          console.error(err);
        });
    });
  });
  