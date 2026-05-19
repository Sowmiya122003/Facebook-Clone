@extends('user.layouts.master')


@section('dashboard-content')
    <div class="container">
        <form method="POST" action="{{ route('post.store') }}" id="create-post" enctype="multipart/form-data">
            @csrf
            <h4 style="text-align: center" class="pt-3">Create post</h4>
            <div class="row">
                <div class="mb-3 col-12 px-3" >
                    <textarea class="form-control" id="description" name="description" rows="3" placeholder="write something here..."></textarea>
                </div>
                <div class="mb-3 col-12 px-3">
                    <div class="post_attachment">
                        <input type="file" id="attachment" name="attachment" accept="image/*"/>
                        <small class="text-muted image_text" >Drop or pick the image</small>
                        <img src="" alt="" id="post_preview" style="display: none"/>
                    </div>
                </div>
                <div class="mb-3 col-12 px-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="visibility" name="visibility" checked>
                        <label class="form-check-label" for="visibility">is Public?</label>
                    </div>
                </div>
                <div class="mb-3 col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Post</button>
                </div>
            </div>
        </form>
    </div>
@endsection


@push('styles')
<style>
    .container{
        width: 430px;
        margin:40px auto;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
    }
    #create-post{
        max-width: 450px;
        margin: 30px auto 0;
    }

    .post_attachment{
        position: relative;
        height: 200px;
        width: 100%;
        border-radius: 6px;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px dotted #888;
    }

    .post_attachment input[type="file"]{
        position: absolute;
        width: 100%;
        height: 100%;

        opacity: 0;
    }

    #post_preview{
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 100%;

    }
</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


<script>
    $(document).ready(function(){
        $('#attachment').on('change', function(e){
            let file = this.files[0];
            // contains image details

            if(file){
                let blobUrl = URL.createObjectURL(file);
                // creates temporary url to preview the image
                $('#post_preview').attr('src', blobUrl);
                $('#post_preview').show();
                $('.image_text').hide();
            }
        });
    });
</script>
@endpush
