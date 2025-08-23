class Task extends Model
{
    protected $fillable = ['project_id','user_id','title','description','deadline','status','progress'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
