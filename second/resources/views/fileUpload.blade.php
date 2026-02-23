<div>
   <h2>File Upload</h2>

   <form action="/upload" method="post" enctype="multipart/form-data">
   @csrf
   <input type="file" name="file">
   
   <button>Submit</button>
   </form>
</div>
