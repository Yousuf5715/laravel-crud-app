<?php

namespace App\Http;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Laravel CRUD API Documentation",
 *     description="API documentation for Laravel Posts CRUD application",
 *     @OA\Contact(
 *         name="Developer",
 *         email="developer@example.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://127.0.0.1:8000",
 *     description="Development Server"
 * )
 * 
 * @OA\Schema(
 *     schema="Post",
 *     title="Post model",
 *     description="Post model",
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         format="int64",
 *         description="ID",
 *         example=1
 *     ),
 *     @OA\Property(
 *         property="title",
 *         type="string",
 *         description="Title of the post",
 *         example="Sample Post Title"
 *     ),
 *     @OA\Property(
 *         property="content",
 *         type="string",
 *         description="Content of the post",
 *         example="This is a sample post content."
 *     ),
 *     @OA\Property(
 *         property="created_at",
 *         type="string",
 *         format="date-time",
 *         description="Creation date",
 *         example="2023-01-01T00:00:00.000000Z"
 *     ),
 *     @OA\Property(
 *         property="updated_at",
 *         type="string",
 *         format="date-time",
 *         description="Last update date",
 *         example="2023-01-01T00:00:00.000000Z"
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="PostRequest",
 *     title="Post Request",
 *     description="Post request data",
 *     required={"title", "content"},
 *     @OA\Property(
 *         property="title",
 *         type="string",
 *         description="Title of the post",
 *         example="Sample Post Title",
 *         maxLength=255
 *     ),
 *     @OA\Property(
 *         property="content",
 *         type="string",
 *         description="Content of the post",
 *         example="This is a sample post content."
 *     )
 * )
 */
class SwaggerAnnotations {}
