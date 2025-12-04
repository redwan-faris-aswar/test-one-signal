<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Ladumor\OneSignal\OneSignal;
use App\Models\Tag;
use App\Models\UserTag;

class NotificationController extends Controller
{
    // Display the test page
    public function index()
    {
        return view('notification-test');
    }

    // Send notification to all subscribers
    public function sendToAll(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $fields = [
            'included_segments' => ['All'],
            'contents' => ['en' => $request->message],
            'headings' => ['en' => $request->title],
        ];

        if ($request->url) {
            $fields['url'] = $request->url;
        }

        $message = OneSignal::sendPush($fields);

        return response()->json([
            'success' => true,
            'message' => 'Notification sent successfully',
            'data' => $message
        ]);
    }

    // Send notification to specific user by player_id
    public function sendToUser(Request $request)
    {
        $request->validate([
            'player_id' => 'required|string',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $fields = [
            'include_player_ids' => [$request->player_id],
            'contents' => ['en' => $request->message],
            'headings' => ['en' => $request->title],
        ];

        if ($request->url) {
            $fields['url'] = $request->url;
        }

        $message = OneSignal::sendPush($fields);

        return response()->json([
            'success' => true,
            'message' => 'Notification sent to user successfully',
            'data' => $message
        ]);
    }

    // Send notification with custom data
    public function sendWithData(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $fields = [
            'included_segments' => ['All'],
            'contents' => ['en' => $request->message],
            'headings' => ['en' => $request->title],
            'data' => [
                'custom_key' => $request->custom_data ?? 'Custom Value',
                'action' => $request->action ?? 'open_app',
            ],
        ];

        if ($request->url) {
            $fields['url'] = $request->url;
        }

        $message = OneSignal::sendPush($fields);

        return response()->json([
            'success' => true,
            'message' => 'Notification with custom data sent successfully',
            'data' => $message
        ]);
    }

    // Get all devices/players
    public function getDevices()
    {
        try {
            $devices = OneSignal::getDevices();
            return response()->json([
                'success' => true,
                'devices' => $devices
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // View notification
    public function viewNotification($id)
    {
        try {
            $notification = OneSignal::viewNotification($id);
            return response()->json([
                'success' => true,
                'notification' => $notification
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ==================== TAG MANAGEMENT ====================

    /**
     * Get all tags
     */
    public function getAllTags()
    {
        try {
            $tags = Tag::with('userTags')->get();
            return response()->json([
                'success' => true,
                'tags' => $tags
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new tag
     */
    public function createTag(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:tags,name',
            'key' => 'required|string|unique:tags,key',
            'description' => 'nullable|string',
        ]);

        try {
            $tag = Tag::create([
                'name' => $request->name,
                'key' => $request->key,
                'description' => $request->description,
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tag created successfully',
                'tag' => $tag
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a tag
     */
    public function updateTag(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|string|unique:tags,name,' . $id,
            'key' => 'sometimes|string|unique:tags,key,' . $id,
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        try {
            $tag = Tag::findOrFail($id);
            $tag->update($request->only(['name', 'key', 'description', 'is_active']));

            return response()->json([
                'success' => true,
                'message' => 'Tag updated successfully',
                'tag' => $tag
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a tag
     */
    public function deleteTag($id)
    {
        try {
            $tag = Tag::findOrFail($id);
            $tag->delete();

            return response()->json([
                'success' => true,
                'message' => 'Tag deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Assign tag to a player (backend - saved to database AND OneSignal)
     */
    public function assignTagToPlayer(Request $request)
    {
        try {
            $request->validate([
                'player_id' => 'required|string',
                'tag_id' => 'required|integer|exists:tags,id',
                'value' => 'nullable|string',
            ]);

            $tag = Tag::findOrFail($request->tag_id);
            $value = $request->value ?? '1';

            // Save to local database
            UserTag::assignTag($request->player_id, $tag->id, $value);

            // Sync to OneSignal using REST API
            $client = new \GuzzleHttp\Client();
            
            try {
                $response = $client->request('PUT', 
                    'https://onesignal.com/api/v1/players/' . $request->player_id,
                    [
                        'headers' => [
                            'Authorization' => 'Basic ' . config('one-signal.authorize'),
                            'Content-Type' => 'application/json',
                        ],
                        'json' => [
                            'app_id' => config('one-signal.app_id'),
                            'tags' => [
                                $tag->key => $value
                            ]
                        ],
                        'http_errors' => false // Don't throw exceptions on HTTP errors
                    ]
                );

                $statusCode = $response->getStatusCode();
                $responseBody = json_decode($response->getBody()->getContents(), true);

                if ($statusCode >= 200 && $statusCode < 300) {
                    return response()->json([
                        'success' => true,
                        'message' => "Tag '{$tag->name}' assigned successfully to OneSignal and database!",
                        'tag' => [
                            'name' => $tag->name,
                            'key' => $tag->key,
                            'value' => $value
                        ],
                        'onesignal_response' => $responseBody
                    ]);
                } else {
                    return response()->json([
                        'success' => true,
                        'message' => "Tag saved to database, but OneSignal update failed (Status: {$statusCode})",
                        'tag' => [
                            'name' => $tag->name,
                            'key' => $tag->key,
                            'value' => $value
                        ],
                        'onesignal_error' => $responseBody
                    ]);
                }

            } catch (\GuzzleHttp\Exception\RequestException $e) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tag saved to database, but OneSignal API error: ' . $e->getMessage(),
                    'tag' => [
                        'name' => $tag->name,
                        'key' => $tag->key,
                        'value' => $value
                    ]
                ]);
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
                'trace' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    /**
     * Remove tag from a player (backend - from database AND OneSignal)
     */
    public function removeTagFromPlayer(Request $request)
    {
        try {
            $request->validate([
                'player_id' => 'required|string',
                'tag_id' => 'required|exists:tags,id',
            ]);

            $tag = Tag::findOrFail($request->tag_id);

            // Remove from local database
            UserTag::removeTag($request->player_id, $tag->id);

            // Remove from OneSignal (set to empty string)
            $client = new \GuzzleHttp\Client();
            
            try {
                $response = $client->request('PUT',
                    'https://onesignal.com/api/v1/players/' . $request->player_id,
                    [
                        'headers' => [
                            'Authorization' => 'Basic ' . config('one-signal.authorize'),
                            'Content-Type' => 'application/json',
                        ],
                        'json' => [
                            'app_id' => config('one-signal.app_id'),
                            'tags' => [
                                $tag->key => '' // Empty string removes the tag
                            ]
                        ],
                        'http_errors' => false
                    ]
                );

                $responseBody = json_decode($response->getBody()->getContents(), true);

                return response()->json([
                    'success' => true,
                    'message' => "Tag '{$tag->name}' removed successfully!",
                    'onesignal_response' => $responseBody
                ]);

            } catch (\Exception $apiError) {
                return response()->json([
                    'success' => true,
                    'message' => "Tag removed from database, but OneSignal API error: " . $apiError->getMessage()
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all tags for a specific player
     */
    public function getPlayerTags($playerId)
    {
        try {
            $tags = UserTag::where('player_id', $playerId)
                ->with('tag')
                ->get()
                ->map(function ($userTag) {
                    return [
                        'id' => $userTag->tag->id,
                        'name' => $userTag->tag->name,
                        'key' => $userTag->tag->key,
                        'value' => $userTag->value,
                    ];
                });

            return response()->json([
                'success' => true,
                'tags' => $tags
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send notification to users with specific tag
     */
    public function sendToTag(Request $request)
    {
        $request->validate([
            'tag_id' => 'required|exists:tags,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            $tag = Tag::findOrFail($request->tag_id);

            // Build OneSignal filter for tag
            $fields = [
                'filters' => [
                    ['field' => 'tag', 'key' => $tag->key, 'relation' => '=', 'value' => '1']
                ],
                'contents' => ['en' => $request->message],
                'headings' => ['en' => $request->title],
            ];

            if ($request->url) {
                $fields['url'] = $request->url;
            }

            $response = OneSignal::sendPush($fields);

            return response()->json([
                'success' => true,
                'message' => "Notification sent to users with tag: {$tag->name}",
                'data' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send notification to users with multiple tags (AND condition)
     */
    public function sendToMultipleTags(Request $request)
    {
        $request->validate([
            'tag_ids' => 'required|array|min:1',
            'tag_ids.*' => 'exists:tags,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'condition' => 'required|in:AND,OR', // AND = all tags, OR = any tag
        ]);

        try {
            $tags = Tag::whereIn('id', $request->tag_ids)->get();
            
            // Build filters based on condition
            $filters = [];
            foreach ($tags as $index => $tag) {
                $filters[] = ['field' => 'tag', 'key' => $tag->key, 'relation' => '=', 'value' => '1'];
                
                // Add operator between filters (except for last one)
                if ($index < count($tags) - 1) {
                    $filters[] = ['operator' => $request->condition];
                }
            }

            $fields = [
                'filters' => $filters,
                'contents' => ['en' => $request->message],
                'headings' => ['en' => $request->title],
            ];

            if ($request->url) {
                $fields['url'] = $request->url;
            }

            $response = OneSignal::sendPush($fields);

            $tagNames = $tags->pluck('name')->implode(', ');
            return response()->json([
                'success' => true,
                'message' => "Notification sent to users with tags ({$request->condition}): {$tagNames}",
                'data' => $response
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk assign tags to a player (backend - database AND OneSignal)
     */
    public function bulkAssignTags(Request $request)
    {
        try {
            $request->validate([
                'player_id' => 'required|string',
                'tags' => 'required|array|min:1',
                'tags.*.tag_id' => 'required|exists:tags,id',
                'tags.*.value' => 'nullable|string',
            ]);

            $oneSignalTags = [];
            
            foreach ($request->tags as $tagData) {
                $tag = Tag::findOrFail($tagData['tag_id']);
                $value = $tagData['value'] ?? '1';
                
                // Save to local database
                UserTag::assignTag($request->player_id, $tag->id, $value);
                
                // Prepare for OneSignal
                $oneSignalTags[$tag->key] = $value;
            }

            // Send all tags to OneSignal in one request
            $client = new \GuzzleHttp\Client();
            
            try {
                $response = $client->request('PUT',
                    'https://onesignal.com/api/v1/players/' . $request->player_id,
                    [
                        'headers' => [
                            'Authorization' => 'Basic ' . config('one-signal.authorize'),
                            'Content-Type' => 'application/json',
                        ],
                        'json' => [
                            'app_id' => config('one-signal.app_id'),
                            'tags' => $oneSignalTags
                        ],
                        'http_errors' => false
                    ]
                );

                $responseBody = json_decode($response->getBody()->getContents(), true);

                return response()->json([
                    'success' => true,
                    'message' => count($request->tags) . ' tags assigned successfully to OneSignal and database!',
                    'onesignal_response' => $responseBody
                ]);

            } catch (\Exception $apiError) {
                return response()->json([
                    'success' => true,
                    'message' => 'Tags saved to database, but OneSignal API error: ' . $apiError->getMessage()
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
