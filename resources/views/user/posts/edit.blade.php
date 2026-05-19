@extends('user.layouts.master')


@section('dashboard-content')
    <div class="container">

        <form method="POST" action="{{ route('post.update', $post->id) }}" id="create-post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <h4 style="text-align: center">Edit Post</h4>
            <div class="row">
                <div class="mb-3 col-12" >
                   <textarea class="form-control" id="description" name="description" rows="3" >{{ $post->description }}</textarea>
                 </div>
                <div class="mb-3 col-12 ">
                    <div class="post_attachment">
                        <input type="file" id="attachment" name="attachment" accept="image/*"/>
                        <small class="text-muted image_text" @if(!empty($post->attachment)) style="display:none" @endif >Drop or pick the image</small>
                        <img src="{{ asset($post->attachment) }}" alt="" id="post_preview" @if(empty($post->attachment)) style="display:none" @endif />
                    </div>
                </div>
                <div class="mb-3 col-12">

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="visibility" name="visibility" @checked($post->visibility==1)>
                        <label class="form-check-label" for="visibility">is Public?</label>
                    </div>
                </div>
                <div class="mb-3 col-12 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Edit</button>
                </div>
            </div>
        </form>

    </div>
@endsection


@push('styles')
<style>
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






