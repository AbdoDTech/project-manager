<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\BaseController;
use App\Http\Resources\Project as ProjectResource;
use Validator;

class ProjectController extends BaseController
{
    public function index()
    {
        $projects = Project::all();
        return $this->sendResponse(ProjectResource::collection($projects), 'projects retreived seccssfuly');
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'title' => 'required',
            'desc' => 'required',
            'pages' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error', $validator->errors());
        }else{
            $project = Project::create($input);
            return $this->sendResponse($project, 'Project created seccussfuly!');
        }
    }

    public function show($id)
    {
        $project = Project::find($id);
        if(is_null($project)){
            return $this->sendError('Project Not Found');
        }
        return $this->sendResponse(new ProjectResource($project), 'Project Found seccussfuly!');
    }

    public function update(Request $request, Project $project)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'title' => 'required',
            'desc' => 'required',
            'pages' => 'required'
        ]);

        if($validator->fails()){
            return $this->sendError('Validation Error', $validator->errors());
        }
        $project->title = $input['title'];
        $project->desc = $input['desc'];
        $project->pages = $input['pages'];
        $project->save();
        return $this->sendResponse(new ProjectResource($project), 'Project updated seccussfuly!');
        
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return $this->sendResponse(new ProjectResource($project), 'Project deleted seccussfuly!');
    }
}
