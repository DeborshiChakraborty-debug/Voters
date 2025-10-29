<?php

namespace App\Http\Controllers;

use App\Models\ChatResponse;
use App\Models\ChatLog;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    use AuthorizesRequests;
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|min:2|max:500',
        ]);

        $message = strtolower(trim($validated['message']));
        $response = $this->findResponse($message);

        // Log the chat interaction
        ChatLog::create([
            'user_id' => Auth::id() ?? null,
            'message' => $message,
            'response' => $response,
        ]);

        return response()->json([
            'message' => $message,
            'response' => $response,
        ]);
    }

    private function findResponse($message)
    {
        // Search for keywords in predefined responses
        $chatResponse = ChatResponse::where('keyword', 'LIKE', "%{$message}%")
            ->first();

        if ($chatResponse) {
            return $chatResponse->response;
        }

        // Check for keyword matches
        $keywords = ['register', 'vote', 'result', 'election', 'admin', 'contact', 'help', 'how'];
        $matches = [];

        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                $matches[] = $keyword;
            }
        }

        // Get response for the most relevant keyword
        if (!empty($matches)) {
            $response = ChatResponse::whereIn('keyword', $matches)->first();
            if ($response) {
                return $response->response;
            }
        }

        // Default response
        return "I'm Vibe Coder, your election assistant! I can help you with: how to register, how to vote, how to see results, and more. Please ask your question!";
    }

    public function getChatResponses()
    {
        $responses = ChatResponse::all();
        return response()->json($responses);
    }

    public function adminAddResponse(Request $request)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'keyword' => 'required|string|max:255|unique:chat_responses,keyword',
            'response' => 'required|string|min:10',
        ]);

        ChatResponse::create($validated);
        return response()->json(['success' => 'Response added successfully!']);
    }

    public function adminUpdateResponse(Request $request, ChatResponse $chatResponse)
    {
        $this->authorize('admin');

        $validated = $request->validate([
            'keyword' => 'required|string|max:255|unique:chat_responses,keyword,' . $chatResponse->id,
            'response' => 'required|string|min:10',
        ]);

        $chatResponse->update($validated);
        return response()->json(['success' => 'Response updated successfully!']);
    }

    public function adminDeleteResponse(ChatResponse $chatResponse)
    {
        $this->authorize('admin');
        $chatResponse->delete();
        return response()->json(['success' => 'Response deleted successfully!']);
    }
}
