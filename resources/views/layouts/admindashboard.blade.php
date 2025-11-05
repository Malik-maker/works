<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
  <title>AstuteFarm</title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Mantis is made using Bootstrap 5 design framework. Download the free admin template & use it for your project.">
  <meta name="keywords" content="Mantis, Dashboard UI Kit, Bootstrap 5, Admin Template, Admin Dashboard, CRM, CMS, Bootstrap Admin Template">
  <meta name="author" content="CodedThemes">

  <!-- [Favicon] icon -->
  <link rel="icon" href="../assets/images/favicon.svg" type="image/x-icon"> <!-- [Google Font] Family -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
<!-- [Tabler Icons] https://tablericons.com -->
<!-- <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css" > -->
<link href="{{ asset('css/tabler-icons.min.css') }}" rel="stylesheet" />
<!-- [Feather Icons] https://feathericons.com -->
<!-- <link rel="stylesheet" href="../assets/fonts/feather.css" > -->
<link href="{{ asset('css/feather.css') }}" rel="stylesheet" />
<!-- [Font Awesome Icons] https://fontawesome.com/icons -->
<link rel="stylesheet" href="../assets/fonts/fontawesome.css" >
<!-- [Material Icons] https://fonts.google.com/icons -->
<!-- <link rel="stylesheet" href="../assets/fonts/material.css" > -->
<link href="{{ asset('css/material.css') }}" rel="stylesheet" />
<!-- [Template CSS Files] -->
<!-- <link rel="stylesheet" href="../assets/css/style.css" id="main-style-link" >
<link rel="stylesheet" href="../assets/css/style-preset.css" > -->
<link href="{{ asset('css/style-preset.css') }}" rel="stylesheet" />
<link href="{{ asset('css/style.css') }}" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


</head>
<!-- [Head] end -->
<!-- [Body] Start -->
<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
  <!-- [ Pre-loader ] start -->

  
<x-admin-navbar />

<x-admin-sidebar />

<div class="pc-container">
@yield('content') 
</div>

  <!-- [Page Specific JS] start -->

  <script src="{{ asset('js/apexcharts.min.js') }}"></script>
  <!-- <script src="../assets/js/plugins/apexcharts.min.js"></script> -->
   
  <script src="{{ asset('js/dashboard-default.js') }}"></script>
  <!-- <script src="../assets/js/pages/dashboard-default.js"></script> -->

  <!-- [Page Specific JS] end -->
  <!-- Required Js -->
  <script src="{{ asset('js/popper.min.js') }}"></script>
  <!-- <script src="../assets/js/plugins/popper.min.js"></script> -->
  <script src="{{ asset('js/simplebar.min.js') }}"></script>
  <!-- <script src="../assets/js/plugins/simplebar.min.js"></script> -->
  <script src="{{ asset('js/bootstrap.min.js') }}"></script>
  <!-- <script src="../assets/js/plugins/bootstrap.min.js"></script> -->
  <script src="{{ asset('js/core/custom-font.js') }}"></script>
  <!-- <script src="../assets/js/fonts/custom-font.js"></script> -->
  <script src="{{ asset('js/pcoded.js') }}"></script>
  <!-- <script src="../assets/js/pcoded.js"></script> -->
  <script src="{{ asset('js/feather.min.js') }}"></script>
  <!-- <script src="../assets/js/plugins/feather.min.js"></script> -->
  <script src="https://kit.fontawesome.com/54a42e235e.js" crossorigin="anonymous"></script>
  

  
  <script>layout_change('light');</script>
  
  
  
  
  <script>change_box_container('false');</script>
  
  
  
  <script>layout_rtl_change('false');</script>
  
  
  <script>preset_change("preset-1");</script>
  
  
  <script>font_change("Public-Sans");</script>


  <!-- Preview Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('imageInput');
    const previewContainer = document.getElementById('imagePreview');

    input.addEventListener('change', function() {
        previewContainer.innerHTML = ''; // Clear previous previews
        const files = input.files;

        if (files.length > 0) {
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.classList.add('rounded', 'border');
                    img.style.width = '100px';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';
                    img.style.margin = '5px';
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
    });
});
</script>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.x/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')

</body>

<!-- [Body] end -->

</html>