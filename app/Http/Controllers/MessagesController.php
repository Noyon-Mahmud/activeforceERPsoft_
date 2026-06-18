<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessagesController extends Controller
{
    /**
     * Display inbox messages
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'inbox'); // inbox, sent, department, role
        
        $messagesQuery = Message::with(['sender', 'receiver', 'senderDepartment', 'receiverDepartment', 'senderRole', 'receiverRole', 'parent']);
        
        if ($filter === 'inbox') {
            $messages = Message::with(['sender', 'receiver', 'senderDepartment', 'receiverDepartment', 'senderRole', 'receiverRole', 'parent'])
                ->where(function($query) use ($user) {
                    $query->where('receiver_id', $user->id);
                    
                    // Department messages
                    if ($user->employee && $user->employee->department_id) {
                        $query->orWhere(function($q) use ($user) {
                            $q->where('receiver_department_id', $user->employee->department_id)
                              ->whereNull('receiver_id');
                        });
                    }
                    
                    // Role messages
                    if ($user->role_id) {
                        $query->orWhere(function($q) use ($user) {
                            $q->where('receiver_role_id', $user->role_id)
                              ->whereNull('receiver_id')
                              ->whereNull('receiver_department_id');
                        });
                    }
                })
                ->orderBy('created_at', 'desc')
                ->get();
            
        } elseif ($filter === 'sent') {
            $messages = Message::with(['sender', 'receiver', 'senderDepartment', 'receiverDepartment', 'senderRole', 'receiverRole', 'parent'])
                ->where('sender_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $messages = collect([]);
        }
        
        // Get unread count
        $unreadCount = Message::where('is_read', false)
            ->where(function($query) use ($user) {
                // Direct messages
                $query->where('receiver_id', $user->id);
                
                // Department messages (if user has department)
                if ($user->employee && $user->employee->department_id) {
                    $query->orWhere(function($q) use ($user) {
                        $q->where('receiver_department_id', $user->employee->department_id)
                          ->whereNull('receiver_id');
                    });
                }
                
                // Role messages (if user has role)
                if ($user->role_id) {
                    $query->orWhere(function($q) use ($user) {
                        $q->where('receiver_role_id', $user->role_id)
                          ->whereNull('receiver_id')
                          ->whereNull('receiver_department_id');
                    });
                }
            })
            ->count();
        
        // Get departments and roles for compose form
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $roles = Role::where('is_active', true)->orderBy('name')->get();
        $users = User::where('id', '!=', $user->id)->orderBy('name')->get();
        
        return view('dashboard.messages.index', compact('messages', 'unreadCount', 'departments', 'roles', 'users', 'filter'));
    }
    
    /**
     * Get unread message count (AJAX)
     */
    public function unreadCount()
    {
        $user = Auth::user();
        
        $count = Message::where('is_read', false)
            ->where(function($query) use ($user) {
                // Direct messages
                $query->where('receiver_id', $user->id);
                
                // Department messages (if user has department)
                if ($user->employee && $user->employee->department_id) {
                    $query->orWhere(function($q) use ($user) {
                        $q->where('receiver_department_id', $user->employee->department_id)
                          ->whereNull('receiver_id');
                    });
                }
                
                // Role messages (if user has role)
                if ($user->role_id) {
                    $query->orWhere(function($q) use ($user) {
                        $q->where('receiver_role_id', $user->role_id)
                          ->whereNull('receiver_id')
                          ->whereNull('receiver_department_id');
                    });
                }
            })
            ->count();
        
        return response()->json(['count' => $count]);
    }
    
    /**
     * Show a specific message
     */
    public function show(Message $message)
    {
        $user = Auth::user();
        
        // Check if user has access to this message
        $userDepartmentId = $user->employee ? $user->employee->department_id : null;
        
        if ($message->receiver_id != $user->id 
            && $message->receiver_department_id != $userDepartmentId
            && $message->receiver_role_id != $user->role_id
            && $message->sender_id != $user->id) {
            return redirect()->route('messages')->with('error', 'You do not have access to this message.');
        }
        
        // Mark as read if receiver
        if ($message->receiver_id == $user->id && !$message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now()
            ]);
        }
        
        // Load replies
        $message->load('replies.sender', 'replies.receiver');
        
        // Get departments and roles for reply form
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        $roles = Role::where('is_active', true)->orderBy('name')->get();
        $users = User::where('id', '!=', $user->id)->orderBy('name')->get();
        
        return view('dashboard.messages.show', compact('message', 'departments', 'roles', 'users'));
    }
    
    /**
     * Store a new message
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_type' => 'required|in:user,department,role',
            'receiver_id' => 'required',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);
        
        $user = Auth::user();
        $senderDepartmentId = $user->employee->department_id ?? null;
        $senderRoleId = $user->role_id;
        
        $messageData = [
            'sender_id' => $user->id,
            'sender_department_id' => $senderDepartmentId,
            'sender_role_id' => $senderRoleId,
            'subject' => $validated['subject'],
            'body' => $validated['body'],
        ];
        
        if ($validated['receiver_type'] === 'user') {
            $messageData['receiver_id'] = $validated['receiver_id'];
        } elseif ($validated['receiver_type'] === 'department') {
            $messageData['receiver_department_id'] = $validated['receiver_id'];
        } elseif ($validated['receiver_type'] === 'role') {
            $messageData['receiver_role_id'] = $validated['receiver_id'];
        }
        
        $message = Message::create($messageData);
        
        return redirect()->route('messages.show', $message)->with('success', 'Message sent successfully!');
    }
    
    /**
     * Reply to a message
     */
    public function reply(Request $request, Message $message)
    {
        $validated = $request->validate([
            'body' => 'required|string',
        ]);
        
        $user = Auth::user();
        $senderDepartmentId = $user->employee->department_id ?? null;
        $senderRoleId = $user->role_id;
        
        // Determine receiver
        $receiverId = null;
        $receiverDepartmentId = null;
        $receiverRoleId = null;
        
        if ($message->sender_id == $user->id) {
            // Replying to original receiver
            $receiverId = $message->receiver_id;
            $receiverDepartmentId = $message->receiver_department_id;
            $receiverRoleId = $message->receiver_role_id;
        } else {
            // Replying to sender
            $receiverId = $message->sender_id;
            $receiverDepartmentId = $message->sender_department_id;
            $receiverRoleId = $message->sender_role_id;
        }
        
        $reply = Message::create([
            'sender_id' => $user->id,
            'sender_department_id' => $senderDepartmentId,
            'sender_role_id' => $senderRoleId,
            'receiver_id' => $receiverId,
            'receiver_department_id' => $receiverDepartmentId,
            'receiver_role_id' => $receiverRoleId,
            'subject' => 'Re: ' . $message->subject,
            'body' => $validated['body'],
            'parent_id' => $message->id,
        ]);
        
        return redirect()->route('messages.show', $message)->with('success', 'Reply sent successfully!');
    }
    
    /**
     * Mark message as read
     */
    public function markAsRead(Message $message)
    {
        $user = Auth::user();
        
        if ($message->receiver_id == $user->id) {
            $message->update([
                'is_read' => true,
                'read_at' => now()
            ]);
            
            return response()->json(['success' => true]);
        }
        
        return response()->json(['success' => false], 403);
    }
    
    /**
     * Delete a message
     */
    public function destroy(Message $message)
    {
        $user = Auth::user();
        
        // Only sender or receiver can delete
        if ($message->sender_id != $user->id && $message->receiver_id != $user->id) {
            return redirect()->route('messages')->with('error', 'You do not have permission to delete this message.');
        }
        
        $message->delete();
        
        return redirect()->route('messages')->with('success', 'Message deleted successfully!');
    }
}