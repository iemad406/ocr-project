<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
   @vite('resources/css/app.css')
  <title>Upload Invoice</title>
</head>
<body class="min-h-screen bg-neutral-950 text-white flex items-center justify-center p-4">

  <form id="invoiceForm" class="w-full max-w-md border border-neutral-300 bg-neutral-900/60 p-10 rounded-lg shadow-lg flex flex-col items-center gap-6">
    @csrf
    <label for="invoiceInput" class="text-lg font-medium text-neutral-100">
      Select your invoice
    </label>

    <div class="w-full">
      <input
        id="invoiceInput"
        name="invoice"
        type="file"
        accept=".pdf,.png,.jpg,.jpeg"
        class="block w-full text-sm text-neutral-300 border border-neutral-300 rounded cursor-pointer bg-transparent
               file:mr-4 file:py-2.5 file:px-4 file:border-0 file:border-r file:border-neutral-300
               file:bg-neutral-800 file:text-white file:font-medium hover:file:bg-neutral-700 transition"
      />
    </div>

    <p id="fileName" class="text-sm text-neutral-400 text-center min-h-[1.25rem]">
      No file selected yet
    </p>

    <button
      type="submit"
      id="processBtn"
      class="px-8 py-2.5 border border-neutral-200 rounded bg-transparent text-white font-medium
             hover:bg-white hover:text-neutral-950 active:scale-95 transition"
    >
      Process
    </button>

  </form>

  <script>
    const invoiceInput = document.getElementById('invoiceInput');
    const fileNameDisplay = document.getElementById('fileName');
    const invoiceForm = document.getElementById('invoiceForm');
    let fileName='';
    invoiceInput.addEventListener('change', () => {
      if (invoiceInput.files.length > 0) {
        fileName=invoiceInput.files[0].name;
        fileNameDisplay.textContent = fileName;
        fileNameDisplay.classList.remove('text-neutral-400');
        fileNameDisplay.classList.add('text-emerald-400', 'font-medium');
      } else {
        fileNameDisplay.textContent = 'No file selected yet';
        fileNameDisplay.classList.remove('text-emerald-400', 'font-medium');
        fileNameDisplay.classList.add('text-neutral-400');
      }
    });

    
    invoiceForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (invoiceInput.files.length === 0) {
        fileNameDisplay.textContent = 'Please select an invoice first.';
        fileNameDisplay.classList.remove('text-neutral-400', 'text-emerald-400');
        fileNameDisplay.classList.add('text-red-400');
        return;
      }else{
         const onlyFileName = fileName.split('.')[0];
         const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
         try{
               const response_ = await fetch('/checkInvoiceExitence',{
                    method:'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body:JSON.stringify({'name':onlyFileName})
               });
               const data = await response_.json();
               if(data.exist){
                   alert('The uploaded invoice is exist')
               }else{
                   const formData = new FormData();
                   formData.append('file',invoiceInput.files[0]);
                   try{
                        const responseData = await fetch('/extract',{
                            method:'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body:formData
                        });

                        const resData = await responseData.json();
                        console.log(resData);
                   }catch(er){
                        console.error(`There is an issue:${er}`)
                   }
               }
               console.log(data);
         }catch(error){
            console.error(`There is an error:${error}`);
         }
      }
    });
  </script>

</body>
</html>
