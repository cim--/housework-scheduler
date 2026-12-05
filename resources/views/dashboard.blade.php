@extends('layout/layout')

@section('title', 'Housework task list')

@section('content')
<h1>Task list</h1>

<div class='row'>
  <div class='col'>
<p><a href="{{route('task.construct')}}">New task</a></p>
<h2>Current tasks</h2>
<x-tasktable :active="$active->where('tasktype.scheduler_id', '!=', $oneoff->id)" />
  </div>
    <div class='col'>
	<h2>Event calendar</h2>
	<x-tasktable :active="$active->where('tasktype.scheduler_id', '=', $oneoff->id)" />
    </div>
    <div>
    <p><a href="{{route('item.create')}}">New item</a></p>
    <h2>Required items</h2>
    <table>
      <tr><th>Item</th><th>Done?</th></tr>
      @foreach ($items as $item)
      <tr>
	<td>{{$item->item}}</td>
	<td>
	  <form action='{{route('item.destroy', $item->id)}}' method='post'>
	    {{csrf_field()}}
	    <button type='submit'>Done</button>
	  </form>
	</td>
      </tr>
      @endforeach
    </table>
  </div>
</div>


@stop
