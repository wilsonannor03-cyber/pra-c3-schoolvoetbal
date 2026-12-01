<form action="{{route('register.store')}}" metod="POST">
    @csrf
    <input type="text" name="Name" placeholder="">
    <input type="text" name="email" placeholder="">
    <input type="text" name="password" placeholder="">
    <input type= "submit" value="Submit">
</form>
