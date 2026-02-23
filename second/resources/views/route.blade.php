<div>
   <h2>Hllo</h2>

   <form action="/user" method="post">
   <input type="hidden" name="_method" value="PUT">
   @csrf
   <input type="text" name="UserName">
   <br>
   <br>
   <input type="password" name="password" >
   <br>
   <br>
   <button>Submit</button>
   </form>
</div>
