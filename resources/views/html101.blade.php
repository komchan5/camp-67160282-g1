@extends('template.default')
@section('title', 'Workshop form')
@section('content')
<h1>Workshop #HTML form</h1>
            <form>
                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="fname">ชื่อ</label>
                    </div>
                    <div class="col">
                        <input id="fname" class="form-control">
                    </div class="valid-feedback">
                </div>
                    </div class="invalid-feedback">
                </div>
            </div>
        </div>
                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="lname">สกุล</label>
                    </div>
                    <div class="col">
                        <input id="lname" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="dob">วันเดือนปีเกิด</label>
                    </div>
                    <div class="col">
                        <input type="date" id="dob" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label>เพศ</label>
                    </div>
                    <div class="col">
                        <input type="radio" name="gender" id="male" value="male"> <label for="male">ชาย</label>
                        &nbsp;
                        <input type="radio" name="gender" id="female" value="female"> <label for="female">หญิง</label>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="photo">รูป</label>
                    </div>
                    <div class="col">
                        <input type="file" id="photo" class="form-control">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="address">ที่อยู่</label>
                    </div>
                    <div class="col">
                        <textarea id="address" class="form-control" rows="3"></textarea>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="favcolor">สีที่ชอบ</label>
                    </div>
                    <div class="col">
                        <input type="color" id="favcolor" class="form-control form-control-color">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        <label for="music">แนวเพลงที่ชอบ</label>
                    </div>
                    <div class="col">
                        <select id="music" class="form-control">
                            <option value="">-- เลือกแนวเพลง --</option>
                            <option value="pop">Pop</option>
                            <option value="rock">Rock</option>
                            <option value="jazz">Jazz</option>
                            <option value="hiphop">Hip-Hop</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-sm-12 col-md-4">
                        </div>
                    <div class="col">
                        <input type="checkbox" id="consent">
                        <label for="consent">ยินยอมให้ข้อมูล</label>
                    </div>
                </div>

                <div class="row mt-4 mb-5">
                    <div class="col-sm-12 col-md-4"></div>
                    <div class="col">
                        <button type="reset" class="btn btn-light border">reset</button>
                        <button type="submit" class="btn btn-success">submit</button>
                    </div>
                </div>

            </form>
@endsection

@push('scripts')
    <script>
        let clickMe = function(){
            let fname = document.getElementById('fname')
            //fname.value = "form Click"
            //console.log(fname.value)
            if(fname.value = ""){
                fname.classList.remove('is-invalid')
                fname.classList.add('is-valid')
            }else {
                fname.classList.remove('is-invalid')
                fname.classList.add('is-valid')
            }
        }

        let myfunc = (callback)=>{
            callback("In callback")
        }

        callMe = (parum) => {
            console.log(parum)
        }

        myfunc(callMe)
        let myvar1 = 1
        let myvar2 = "1"
        myvar2 = parseInt(myvar2)

        console.log(myvar1 + myvar1 + "\n\n\ntest")
        console.log(1 == 1)
    </script>
@endpush
